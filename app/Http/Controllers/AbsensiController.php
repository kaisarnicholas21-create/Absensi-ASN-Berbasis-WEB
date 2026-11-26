<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Halaman beranda ASN, isinya ringkasan presensi hari ini sama form
     * buat presensi masuk/pulang.
     */
    public function beranda()
    {
        $user = Auth::user();
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        return view('absensi.beranda', compact('absensiHariIni'));
    }

    /**
     * Riwayat presensi punya ASN yang lagi login.
     */
    public function riwayat()
    {
        $riwayat = Absensi::where('user_id', Auth::id())
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('absensi.riwayat', compact('riwayat'));
    }

    /**
     * Nyatet presensi masuk buat hari ini. Status hadir/terlambat
     * ditentuin otomatis dari jam presensi dibanding Absensi::BATAS_TERLAMBAT,
     * terus unit kerjanya diambil langsung dari akun ASN-nya.
     */
    public function presensiMasuk(Request $request)
    {
        $validated = $request->validate([
            'lokasi_kerja' => ['required', 'in:WFO,WFH'],
            'foto' => ['required', 'string'],
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        if (!$user->unit_kerja) {
            return back()->with('error', 'Unit kerja untuk akunmu belum diatur. Hubungi admin untuk mengaturnya terlebih dahulu sebelum presensi.');
        }

        $today = Carbon::today();

        $existing = Absensi::where('user_id', $user->id)->whereDate('tanggal', $today)->first();
        if ($existing && $existing->jam_masuk) {
            return back()->with('error', 'Kamu sudah presensi masuk hari ini.');
        }

        $path = $this->simpanFotoBase64($validated['foto'], 'masuk');
        $jamSekarang = Carbon::now();
        $status = $jamSekarang->format('H:i') > Absensi::BATAS_TERLAMBAT ? 'terlambat' : 'hadir';

        Absensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $today],
            [
                'lokasi_kerja' => $validated['lokasi_kerja'],
                'unit_kerja' => $user->unit_kerja,
                'jam_masuk' => $jamSekarang->format('H:i:s'),
                'foto_masuk' => $path,
                'lat_masuk' => $validated['lat'],
                'lng_masuk' => $validated['lng'],
                'alamat_masuk' => $validated['alamat'] ?? null,
                'status' => $status,
            ]
        );

        return redirect()->route('absensi.beranda')->with('success', 'Presensi masuk berhasil dicatat.');
    }

    /**
     * Nyatet presensi pulang buat hari ini. ASN-nya harus udah presensi
     * masuk dulu sebelum bisa presensi pulang.
     */
    public function presensiPulang(Request $request)
    {
        $validated = $request->validate([
            'foto' => ['required', 'string'],
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        $absensi = Absensi::where('user_id', $user->id)->whereDate('tanggal', $today)->first();
        if (!$absensi || !$absensi->jam_masuk) {
            return back()->with('error', 'Kamu belum presensi masuk hari ini.');
        }
        if ($absensi->jam_pulang) {
            return back()->with('error', 'Kamu sudah presensi pulang hari ini.');
        }

        $path = $this->simpanFotoBase64($validated['foto'], 'pulang');

        $absensi->update([
            'jam_pulang' => Carbon::now()->format('H:i:s'),
            'foto_pulang' => $path,
            'lat_pulang' => $validated['lat'],
            'lng_pulang' => $validated['lng'],
            'alamat_pulang' => $validated['alamat'] ?? null,
        ]);

        return redirect()->route('absensi.beranda')->with('success', 'Presensi pulang berhasil dicatat.');
    }

    /**
     * Nyimpen foto presensi (data URL base64) ke storage publik, terus
     * balikin path file-nya.
     */
    private function simpanFotoBase64(string $base64, string $tipe): string
    {
        $data = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
        $data = base64_decode($data);
        $filename = 'absensi/' . $tipe . '_' . Auth::id() . '_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.jpg';
        Storage::disk('public')->put($filename, $data);
        return $filename;
    }

    /**
     * Detail satu baris presensi punya ASN yang lagi login (foto, jam,
     * lokasi). Dicek dulu ini beneran punya dia atau bukan, soalnya
     * route-nya di luar grup admin jadi harus divalidasi manual di sini.
     */
    public function riwayatDetail(Absensi $absensi)
    {
        if ($absensi->user_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses ke data presensi ini.');
        }

        return view('absensi.detail', compact('absensi'));
    }

    /* ---------------- ADMIN ---------------- */

    /**
     * Dashboard admin, isinya ringkasan kehadiran, rekap per unit kerja,
     * sama daftar detail kehadiran buat tanggal tertentu (default-nya
     * hari ini).
     */
    public function dashboard(Request $request)
    {
        $tanggal = $request->query('tanggal', Carbon::today()->format('Y-m-d'));

        $totalAsn = User::where('role', 'asn')->count();
        $absensiHariItu = Absensi::with('user')->whereDate('tanggal', $tanggal)->get();

        $summary = [
            'total_asn' => $totalAsn,
            'hadir' => $absensiHariItu->whereIn('status', ['hadir', 'terlambat'])->count(),
            'terlambat' => $absensiHariItu->where('status', 'terlambat')->count(),
            'wfh' => $absensiHariItu->where('lokasi_kerja', 'WFH')->count(),
            'wfo' => $absensiHariItu->where('lokasi_kerja', 'WFO')->count(),
            'belum_presensi' => $totalAsn - $absensiHariItu->count(),
        ];

        // Rekap kehadiran hari itu dikelompokin berdasarkan unit_kerja yang
        // tercatat di tiap baris absensi. Tiap kategori (hadir, terlambat,
        // wfh, wfo) dikasih juga daftar namanya, biar admin gak perlu buka
        // detail satu-satu.
        $namaDaftar = fn ($grup) => $grup->map(fn ($a) => [
            'id' => $a->user->id,
            'name' => $a->user->name,
        ])->values();

        $rekapUnit = $absensiHariItu
            ->groupBy(fn ($a) => $a->unit_kerja ?: 'Tanpa Unit')
            ->map(function ($grup, $unit) use ($namaDaftar) {
                $grupHadir = $grup->whereIn('status', ['hadir', 'terlambat']);
                $grupTerlambat = $grup->where('status', 'terlambat');
                $grupWfh = $grup->where('lokasi_kerja', 'WFH');
                $grupWfo = $grup->where('lokasi_kerja', 'WFO');

                return [
                    'unit' => $unit,
                    'total' => $grup->count(),
                    'hadir' => $grupHadir->count(),
                    'terlambat' => $grupTerlambat->count(),
                    'wfh' => $grupWfh->count(),
                    'wfo' => $grupWfo->count(),
                    'nama_hadir' => $namaDaftar($grupHadir),
                    'nama_terlambat' => $namaDaftar($grupTerlambat),
                    'nama_wfh' => $namaDaftar($grupWfh),
                    'nama_wfo' => $namaDaftar($grupWfo),
                ];
            })
            ->sortByDesc('total')
            ->values();

        return view('absensi.dashboard', [
            'summary' => $summary,
            'absensiHariItu' => $this->paginateKoleksi($absensiHariItu->sortByDesc('jam_masuk')->values(), $request, 15),
            'rekapUnit' => $rekapUnit,
            'tanggal' => $tanggal,
        ]);
    }

    /**
     * Detail satu baris presensi (foto, jam, lokasi) buat ditinjau admin.
     */
    public function detail(Absensi $absensi)
    {
        return view('absensi.detail', compact('absensi'));
    }

    /**
     * Bagi-bagi sebuah Collection jadi halaman-halaman (tanpa nambah query
     * ke database), pake parameter "page" di URL kayak pagination bawaan
     * Laravel pada umumnya.
     */
    private function paginateKoleksi(Collection $data, Request $request, int $perPage): LengthAwarePaginator
    {
        $halaman = LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $item = $data->slice(($halaman - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($item, $data->count(), $perPage, $halaman, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    /**
     * Halaman detail riwayat presensi satu ASN, khusus admin — nampilin
     * total keterlambatan, total hadir/wfh/wfo (sepanjang waktu), sama
     * semua riwayat presensi orang itu.
     */
    public function asnDetail(User $user)
    {
        $semuaAbsensi = Absensi::where('user_id', $user->id)->orderByDesc('tanggal')->get();

        $statAsn = [
            'total_presensi' => $semuaAbsensi->count(),
            'hadir' => $semuaAbsensi->whereIn('status', ['hadir', 'terlambat'])->count(),
            'terlambat' => $semuaAbsensi->where('status', 'terlambat')->count(),
            'wfh' => $semuaAbsensi->where('lokasi_kerja', 'WFH')->count(),
            'wfo' => $semuaAbsensi->where('lokasi_kerja', 'WFO')->count(),
        ];

        $riwayat = Absensi::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->paginate(15);

        return view('absensi.asn_detail', [
            'asn' => $user,
            'statAsn' => $statAsn,
            'riwayat' => $riwayat,
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengujian extends Model
{
    use HasFactory;

    protected $table = 'pengujians';

    // migration defines string primary id of length 36
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'kendaraan_id',
        'pendaftaran_id',
        'data_pengujian_idx',
        'foto_depan',
        'foto_belakang',
        'foto_kiri',
        'foto_kanan',
        'hasil_pra_uji',
        'keterangan_tidak_lulus_pra_uji',
        'pic_pra_uji',
        'emisi_bensin_co',
        'emisi_bensin_hc',
        'emisi_diesel',
        'hasil_uji_emisi',
        'keterangan_tidak_lulus_uji_emisi',
        'pic_uji_emisi',
        'hasil_uji_pit_lift',
        'keterangan_tidak_lulus_uji_pit_lift',
        'pic_uji_pit_lift',
        'kuat_pancar_kiri',
        'kuat_pancar_kanan',
        'simpang_kiri',
        'simpang_kanan',
        'hasil_uji_lampu',
        'keterangan_tidak_lulus_uji_lampu',
        'pic_uji_lampu',
        'daya_rem_sumbu_1',
        'daya_rem_sumbu_2',
        'daya_rem_sumbu_3',
        'daya_rem_sumbu_4',
        'daya_rem_sumbu_5',
        'daya_rem_sumbu_6',
        'daya_rem_sumbu_parkir',
        'daya_rem_s1_l',
        'daya_rem_s1_r',
        'daya_rem_s2_l',
        'daya_rem_s2_r',
        'daya_rem_s3_l',
        'daya_rem_s3_r',
        'daya_rem_s4_l',
        'daya_rem_s4_r',
        'daya_rem_parkir_l',
        'daya_rem_parkir_r',
        'selisih_daya_rem_sumbu_1',
        'selisih_daya_rem_sumbu_2',
        'selisih_daya_rem_sumbu_3',
        'selisih_daya_rem_sumbu_4',
        'selisih_daya_rem_sumbu_5',
        'selisih_daya_rem_sumbu_6',
        'hasil_uji_rem',
        'keterangan_tidak_lulus_uji_rem',
        'pic_uji_rem',
        'lebar_kuncup',
        'hasil_uji_kuncup',
        'keterangan_tidak_lulus_uji_kuncup',
        'pic_uji_kuncup',
        'kecepatan',
        'hasil_uji_speedo',
        'keterangan_tidak_lulus_uji_speedo',
        'pic_uji_speedo',
        'pic_verifikator',
        'hasil_pengujian',
        'keterangan_tidak_lulus',
        'kemenhub_lastexam_result',
        'active',
        'persetujuan_penguji',
    ];

    protected $casts = [
        'data_pengujian_idx' => 'integer',
        'hasil_pra_uji' => 'integer',
        'pic_pra_uji' => 'integer',
        'hasil_uji_emisi' => 'integer',
        'pic_uji_emisi' => 'integer',
        'hasil_uji_pit_lift' => 'integer',
        'pic_uji_pit_lift' => 'integer',
        'hasil_uji_lampu' => 'integer',
        'pic_uji_lampu' => 'integer',
        'hasil_uji_rem' => 'integer',
        'pic_uji_rem' => 'integer',
        'hasil_uji_kuncup' => 'integer',
        'pic_uji_kuncup' => 'integer',
        'hasil_uji_speedo' => 'integer',
        'pic_uji_speedo' => 'integer',
        'pic_verifikator' => 'integer',
        'hasil_pengujian' => 'integer',
        'kemenhub_lastexam_result' => 'array',
        'active' => 'integer',
        'persetujuan_penguji' => 'array',
    ];

    // relations
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id', 'id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id', 'id');
    }

    public function user_pra_uji()
    {
        return $this->belongsTo(User::class, 'pic_pra_uji', 'id');
    }

    public function user_uji_emisi()
    {
        return $this->belongsTo(User::class, 'pic_uji_emisi', 'id');
    }

    public function user_uji_pit_lift()
    {
        return $this->belongsTo(User::class, 'pic_uji_pit_lift', 'id');
    }

    public function user_uji_lampu()
    {
        return $this->belongsTo(User::class, 'pic_uji_lampu', 'id');
    }

    public function user_uji_rem()
    {
        return $this->belongsTo(User::class, 'pic_uji_rem', 'id');
    }

    public function user_uji_kuncup()
    {
        return $this->belongsTo(User::class, 'pic_uji_kuncup', 'id');
    }

    public function user_uji_speedo()
    {
        return $this->belongsTo(User::class, 'pic_uji_speedo', 'id');
    }

    public function user_verifikator()
    {
        return $this->belongsTo(User::class, 'pic_verifikator', 'id');
    }

    public function dataPengujian()
    {
        return $this->belongsTo(\App\Models\DataPengujian::class, 'data_pengujian_idx', 'idx');
    }

    /* Helper to create a Pengujian record when a pendaftaran is accepted.
     *
     * @param \Illuminate\Http\Request|array $request
     * @param string $pendaftaran_id
     * @return void
     */
    public static function store($request, $pendaftaran_id)
    {
        $data = new self();
        $data->id = (string) \Illuminate\Support\Str::uuid();
        // $request may be a Request instance or array
        $kendaraanId = is_array($request) ? ($request['kendaraan_id'] ?? null) : ($request->kendaraan_id ?? null);
        $data->kendaraan_id = $kendaraanId;
        $data->pendaftaran_id = $pendaftaran_id;
        $data->active = 1;
        $data->save();
    }

    /**
     * Generate a nomor BAP tidak lulus using the project's numbering scheme.
     * Format: 551.24/{increment}/TL-01/{year}
     * The increment is taken from the last stored nomor_bap_tidak_lulus and incremented by 1.
     *
     * @return string
     */
    public static function generate_no_bap_tidak_lulus()
    {
        $data = self::where('nomor_bap_tidak_lulus', '!=', null)
            ->orderBy('created_at', 'desc')
            ->first();
        $no = 1;
        if (isset($data) && !empty($data->nomor_bap_tidak_lulus)) {
            $numbers = explode("/", $data->nomor_bap_tidak_lulus);
            if (isset($numbers[1])) {
                $last_number = intval($numbers[1]);
                $no = $last_number + 1;
            }
        }
        return sprintf("551.24/%s/TL-01/%s", $no, date("Y"));
    }

    /**
     * Get distinct list of penguji (testers) from pengujian record
     * Returns array of user IDs who performed tests
     * 
     * @return array
     */
    public function getDistinctPengujiAttribute()
    {
        $pengujiIds = [
            $this->pic_pra_uji,
            $this->pic_uji_emisi,
            $this->pic_uji_pit_lift,
            $this->pic_uji_lampu,
            $this->pic_uji_rem,
            $this->pic_uji_kuncup,
            $this->pic_uji_speedo,
        ];

        // Filter null values and get unique IDs
        $pengujiIds = array_filter($pengujiIds, function ($id) {
            return !is_null($id);
        });

        return array_values(array_unique($pengujiIds));
    }

    /**
     * Get penguji users with their details
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPengujiUsers()
    {
        $pengujiIds = $this->distinct_penguji;
        return User::whereIn('id', $pengujiIds)->get();
    }

    /**
     * Initialize approval status for all penguji
     * 
     * @return void
     */
    public function initializeApprovalStatus()
    {
        $pengujiIds = $this->distinct_penguji;
        $approvalStatus = [];
        foreach ($pengujiIds as $index => $userId) {
            $key = 'penguji_' . ($index + 1);
            $approvalStatus[$key] = [
                'user_id' => $userId,
                'status' => 'approved',
                'approved_at' => now()->toDateTimeString(),
            ];
        }

        $this->persetujuan_penguji = $approvalStatus;
        $this->save();
    }

    /**
     * Sync approval status - add new penguji or keep existing approvals
     * This ensures that if new penguji are added after initial approval setup,
     * they are included in the approval system
     * 
     * @return bool Returns true if changes were made
     */
    public function syncApprovalStatus()
    {
        $currentPengujiIds = $this->distinct_penguji;
        $approvalStatus = $this->persetujuan_penguji ?? [];

        // Get user IDs already in approval system
        $existingUserIds = [];
        foreach ($approvalStatus as $data) {
            if (isset($data['user_id'])) {
                $existingUserIds[] = $data['user_id'];
            }
        }

        // Find new penguji that need to be added
        $newPengujiIds = array_diff($currentPengujiIds, $existingUserIds);

        if (empty($newPengujiIds)) {
            return false; // No changes needed
        }

        // Add new penguji to approval status
        $maxIndex = count($approvalStatus);
        foreach ($newPengujiIds as $userId) {
            $maxIndex++;
            $key = 'penguji_' . $maxIndex;
            $approvalStatus[$key] = [
                'user_id' => $userId,
                'status' => 'approved',
                'approved_at' => now()->toDateTimeString(),
            ];
        }

        $this->persetujuan_penguji = $approvalStatus;
        return $this->save();
    }

    /**
     * Update approval status for specific penguji
     * 
     * @param int $userId
     * @param string $status (approved, rejected, pending)
     * @return bool
     */
    public function updateApprovalStatus($userId, $status)
    {
        $approvalStatus = $this->persetujuan_penguji ?? [];

        // Find the penguji key
        foreach ($approvalStatus as $key => $data) {
            if (isset($data['user_id']) && $data['user_id'] == $userId) {
                $approvalStatus[$key]['status'] = $status;
                $approvalStatus[$key]['approved_at'] = now()->toDateTimeString();
                break;
            }
        }

        $this->persetujuan_penguji = $approvalStatus;
        return $this->save();
    }

    /**
     * Check if all penguji have approved
     * 
     * @return bool
     */
    public function allPengujiApproved()
    {
        $approvalStatus = $this->persetujuan_penguji ?? [];

        if (empty($approvalStatus)) {
            return false;
        }

        foreach ($approvalStatus as $data) {
            if (!isset($data['status']) || $data['status'] !== 'approved') {
                return false;
            }
        }

        return true;
    }

    /**
     * Get approval status for specific user
     * 
     * @param int $userId
     * @return string|null
     */
    public function getUserApprovalStatus($userId)
    {
        $approvalStatus = $this->persetujuan_penguji ?? [];

        foreach ($approvalStatus as $data) {
            if (isset($data['user_id']) && $data['user_id'] == $userId) {
                return $data['status'] ?? 'pending';
            }
        }

        return null;
    }
}

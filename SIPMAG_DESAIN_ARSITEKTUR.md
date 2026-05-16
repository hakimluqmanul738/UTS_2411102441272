# Desain Arsitektur Laravel SIPMAG

## Struktur Database dan Migration

SIPMAG adalah Sistem Informasi Pengelolaan Magang yang digunakan oleh mahasiswa, dosen pembimbing, admin program studi, dan perusahaan mitra. Struktur database yang digunakan:

| Tabel | Fungsi |
| --- | --- |
| `users` | Menyimpan akun mahasiswa, dosen pembimbing, dan admin program studi. |
| `companies` | Menyimpan data perusahaan mitra tempat magang. |
| `supervisors` | Menyimpan data dosen pembimbing yang terhubung ke akun user. |
| `internships` | Menyimpan informasi lowongan/program magang dari perusahaan. |
| `applications` | Menyimpan pengajuan magang mahasiswa. |
| `activity_logs` | Menyimpan log kegiatan harian/mingguan mahasiswa selama magang. |

## Migration Laravel untuk Tabel Utama

### 1. Tabel `internships`

```php
Schema::create('internships', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained()->cascadeOnDelete();
    $table->foreignId('supervisor_id')->nullable()->constrained()->nullOnDelete();
    $table->string('title');
    $table->string('division');
    $table->string('location');
    $table->unsignedInteger('quota')->default(1);
    $table->date('start_date');
    $table->date('end_date');
    $table->enum('status', ['draft', 'open', 'closed'])->default('draft');
    $table->text('requirements')->nullable();
    $table->timestamps();
});
```

### 2. Tabel `applications`

```php
Schema::create('applications', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('internship_id')->constrained()->cascadeOnDelete();
    $table->enum('status', ['submitted', 'reviewed', 'accepted', 'rejected', 'completed'])->default('submitted');
    $table->date('submitted_at');
    $table->string('cv_file')->nullable();
    $table->string('proposal_file')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();

    $table->unique(['student_id', 'internship_id']);
});
```

## Hubungan Antar Tabel Eloquent

- `User hasMany Application`
- `User hasOne Supervisor`
- `Company hasMany Internship`
- `Supervisor belongsTo User`
- `Supervisor hasMany Internship`
- `Internship belongsTo Company`
- `Internship belongsTo Supervisor`
- `Internship hasMany Application`
- `Application belongsTo User` sebagai `student`
- `Application belongsTo Internship`
- `Application hasMany ActivityLog`
- `ActivityLog belongsTo Application`

## Contoh Relasi Model

```php
// Internship.php
public function company()
{
    return $this->belongsTo(Company::class);
}

public function supervisor()
{
    return $this->belongsTo(Supervisor::class);
}

public function applications()
{
    return $this->hasMany(Application::class);
}
```

```php
// Application.php
public function student()
{
    return $this->belongsTo(User::class, 'student_id');
}

public function internship()
{
    return $this->belongsTo(Internship::class);
}

public function activityLogs()
{
    return $this->hasMany(ActivityLog::class);
}
```

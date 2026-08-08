<?php

namespace App\Models;

use App\Services\TranslationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Recommendation extends Model
{
    protected $fillable = [
        'prediction_id', 'user_id', 'title', 'title_id', 'description', 'description_id',
        'category', 'priority', 'is_completed', 'gemini_context'
    ];
    protected $casts = ['is_completed' => 'boolean'];

    public function prediction() { return $this->belongsTo(PredictionResult::class); }
    public function user()       { return $this->belongsTo(User::class); }
    public function calendarEvents() { return $this->hasMany(CalendarEvent::class); }
    public function calendarEvent() { return $this->hasOne(CalendarEvent::class); }

    public function categoryIcon(): string
    {
        return match($this->category) {
            'sleep'    => '😴', 'exercise' => '🏃', 'work'     => '💼',
            'mental'   => '🧠', 'social'   => '👥', 'nutrition'=> '🥗',
            default    => '💡',
        };
    }

    public function completionStatus(): array
    {
        $event = $this->calendarEvent;

        if ($event && $event->status === 'completed') {
            return ['key' => 'completed', 'label' => __('Completed'), 'class' => 'bg-emerald-100 text-emerald-700'];
        }

        if ($event) {
            return ['key' => 'pending', 'label' => __('Pending'), 'class' => 'bg-amber-100 text-amber-700'];
        }

        return ['key' => 'not_scheduled', 'label' => __('Not Scheduled'), 'class' => 'bg-slate-100 text-slate-500'];
    }

    public function getTranslatedTitle(): string
    {
        if (app()->getLocale() === 'id') {
            // Priority: DB cache > static lookup > dynamic translate
            if (!empty($this->title_id)) {
                return $this->title_id;
            }

            // Check static lookup
            $static = self::translateRecommendationTitle($this->title);
            if ($static !== $this->title) {
                // Save for next time
                $this->updateQuietly(['title_id' => $static]);
                return $static;
            }

            // Dynamic translate via Gemini
            return $this->translateAndCacheTitle();
        }

        return $this->title;
    }

    public function getTranslatedDescription(): string
    {
        if (app()->getLocale() === 'id') {
            // Priority: DB cache > static lookup > dynamic translate
            if (!empty($this->description_id)) {
                return $this->description_id;
            }

            // Check static lookup
            $static = self::translateRecommendationDescription($this->description);
            if ($static !== $this->description) {
                // Save for next time
                $this->updateQuietly(['description_id' => $static]);
                return $static;
            }

            // Dynamic translate via Gemini
            return $this->translateAndCacheDescription();
        }

        return $this->description;
    }

    protected function translateAndCacheTitle(): string
    {
        try {
            $translator = app(TranslationService::class);
            if (!$translator->isAvailable()) {
                return $this->title;
            }

            $translated = $translator->translate($this->title, 'id', 'en');

            if ($translated !== $this->title) {
                $this->updateQuietly(['title_id' => $translated]);
            }

            return $translated;
        } catch (\Exception $e) {
            \Log::warning('Recommendation translate title failed: ' . $e->getMessage());
            return $this->title;
        }
    }

    protected function translateAndCacheDescription(): string
    {
        try {
            $translator = app(TranslationService::class);
            if (!$translator->isAvailable()) {
                return $this->description;
            }

            $translated = $translator->translate($this->description, 'id', 'en');

            if ($translated !== $this->description) {
                $this->updateQuietly(['description_id' => $translated]);
            }

            return $translated;
        } catch (\Exception $e) {
            \Log::warning('Recommendation translate description failed: ' . $e->getMessage());
            return $this->description;
        }
    }

    public static function translateRecommendationTitle(string $title): string
    {
        $translations = [
            'Practice the 52/17 work-break method' => 'Praktikkan metode kerja-istirahat 52/17',
            'Establish a wind-down bedtime routine' => 'Tetapkan rutinitas tidur yang menenangkan',
            'Exercise 3-4 times per week' => 'Berolahraga 3-4 kali per minggu',
            '5-minute mindfulness check-ins' => 'Cek-in mindfulness 5 menit',
            'Strictly limit work to contracted hours only' => 'Batasi pekerjaan hanya pada jam kontrak saja',
            'Seek professional support immediately' => 'Cari bantuan profesional segera',
            'Take immediate time off if possible' => 'Ambil cuti segera jika memungkinkan',
            'Mandatory 8-hour sleep schedule' => 'Jadwal tidur wajib 8 jam',
            'Establish a strict sleep hygiene regimen' => 'Terapkan regimen kebersihan tidur yang ketat',
            'Practice relaxation techniques daily' => 'Praktikkan teknik relaksasi setiap hari',
            'Take a short walk during lunch breaks' => 'Jalan singkat saat istirahat makan siang',
            'Set boundaries with work communications' => 'Tetapkan batas dengan komunikasi kerja',
            'Prioritize tasks to reduce overwhelm' => 'Prioritaskan tugas untuk mengurangi beban',
            'Use stress management techniques' => 'Gunakan teknik manajemen stres',
            'Take breaks throughout the workday' => 'Ambil istirahat sepanjang hari kerja',
            'Engage in hobbies outside of work' => 'Lakukan hobi di luar pekerjaan',
            'Practice deep breathing exercises' => 'Praktikkan latihan pernapasan dalam',
            'Consider discussing workload with manager' => 'Pertimbangkan membahas beban kerja dengan atasan',
            'Maintain your current healthy work rhythm' => 'Pertahankan ritme kerja sehat Anda saat ini',
            'Set a consistent wake-up time' => 'Tetapkan waktu bangun yang konsisten',
            'Optimize sleep quality further' => 'Optimalkan kualitas tidur lebih lanjut',
            'Try a new physical activity' => 'Coba aktivitas fisik baru',
            'Build a personal learning habit' => 'Bangun kebiasaan belajar pribadi',
            'Strengthen your social connections' => 'Perkuat koneksi sosial Anda',
            'Review nutrition and hydration habits' => 'Tinjau kebiasaan nutrisi dan hidrasi',
            'Practice digital detox after work hours' => 'Praktikkan detoks digital setelah jam kerja',
            'Set up a dedicated workspace' => 'Siapkan ruang kerja khusus',
            'Use time-blocking for deep work' => 'Gunakan pemblokiran waktu untuk kerja fokus',
            'Establish clear end-of-day routines' => 'Tetapkan rutinitas akhir hari yang jelas',
            'Practice gratitude journaling' => 'Praktikkan journaling rasa syukur',
            'Limit caffeine after 2 PM' => 'Batasi kafein setelah pukul 14.00',
            'Take regular screen breaks' => 'Ambil istirahat layar secara teratur',
            'Connect with a mentor or coach' => 'Terhubung dengan mentor atau coach',
            'Set realistic daily goals' => 'Tetapkan tujuan harian yang realistis',
            'Practice progressive muscle relaxation' => 'Praktikkan relaksasi otot progresif',
            'Create a morning routine' => 'Buat rutinitas pagi',
            'Limit alcohol consumption' => 'Batasi konsumsi alkohol',
            'Practice active listening' => 'Praktikkan mendengarkan aktif',
            'Establish work-life boundaries' => 'Tetapkan batas kerja-hidup',
            'Take micro-breaks every hour' => 'Ambil istirahat mikro setiap jam',
            'Keep a stress diary' => 'Simpan diary stres',
            'Practice visualization techniques' => 'Praktikkan teknik visualisasi',
            'Set up sleep environment optimization' => 'Siapkan optimalisasi lingkungan tidur',
            'Consider job crafting strategies' => 'Pertimbangkan strategi job crafting',
            'Practice emotional awareness' => 'Praktikkan kesadaran emosional',
            'Build resilience through challenges' => 'Bangun ketahanan melalui tantangan',
            'Establish a support network' => 'Bangun jaringan pendukung',
            'Practice self-compassion' => 'Praktikkan belas kasihan diri',
            'Limit multitasking' => 'Batasi multitugas',
            'Create buffer time between meetings' => 'Buat waktu buffer antar meeting',
            'Weekly catch-up with a supportive colleague' => 'Ngobrol mingguan dengan kolega yang mendukung',
            'Build positive workplace relationships' => 'Membangun hubungan kerja yang positif',
            'Optimize your workspace ergonomics' => 'Optimalkan ergonomi ruang kerja Anda',
            'Daily 20-minute physical activity minimum' => 'Aktivitas fisik minimal 20 menit setiap hari',
            'Avoid work communications after hours' => 'Hindari komunikasi kerja di luar jam kerja',
            'Schedule weekly social activities' => 'Jadwalkan aktivitas sosial mingguan',
            'Reduce caffeine intake gradually' => 'Kurangi kafein secara bertahap',
            'Turn off work notifications completely' => 'Matikan notifikasi kerja sepenuhnya',
            'Tell a trusted friend what you'."'".'re going through' => 'Ceritakan kepada teman terpercaya apa yang Anda alami',
        ];

        return $translations[$title] ?? $title;
    }

    public static function translateRecommendationDescription(string $description): string
    {
        $translations = [
            'Work focused for 52 minutes then take a 17-minute break. This rhythm maintains productivity while preventing mental fatigue.' => 'Bekerja fokus selama 52 menit kemudian istirahat 17 menit. Ritme ini menjaga produktivitas sambil mencegah kelelahan mental.',
            'Spend the last 30 minutes before sleep screen-free. Read, meditate, or do light stretching to signal your body to rest.' => 'Habiskan 30 menit terakhir sebelum tidur tanpa layar. Baca, meditasi, atau peregangan ringan untuk memberi sinyal tubuh istirahat.',
            'Moderate aerobic exercise significantly reduces stress hormones. Mix activities you enjoy to maintain consistency.' => 'Olahraga aerobik sedang secara signifikan mengurangi hormon stres. Padukan aktivitas yang Anda nikmati untuk menjaga konsistensi.',
            'Set 3 daily reminders for 5-minute breathing exercises. Brief mindfulness practices reduce cumulative stress effectively.' => 'Tetapkan 3 pengingat harian untuk latihan pernapasan 5 menit. Praktik mindfulness singkat efektif mengurangi stres kumulatif.',
            'Stop all work activities once your contracted hours are done. This boundary is critical for recovery and preventing further burnout escalation.' => 'Hentikan semua aktivitas kerja setelah jam kontrak selesai. Batas ini penting untuk pemulihan dan mencegah eskalasi burnout.',
            'Your assessment indicates severe burnout. Please speak with a mental health professional or your company'."'".'s EAP as soon as possible — this level of risk should not be managed alone.' => 'Penilaian Anda menunjukkan burnout parah. Silakan bicarakan dengan profesional kesehatan mental atau EAP perusahaan Anda segera — tingkat risiko ini tidak boleh dikelola sendiri.',
            'Discuss with your manager or HR about taking leave to recover. Continuing at this pace risks serious health consequences.' => 'Diskusikan dengan manajer atau HR tentang mengambil cuti untuk pulih. Lanjut dengan ritme ini berisiko menyebabkan konsekuensi kesehatan serius.',
            'Set a consistent bedtime and wake time to achieve at least 8 hours of sleep. Poor sleep dramatically worsens burnout symptoms.' => 'Tetapkan waktu tidur dan bangun yang konsisten untuk mencapai setidaknya 8 jam tidur. Tidur buruk secara dramatis memperburuk gejala burnout.',
            'Getting only 2 hours of sleep per night is severely exacerbating your stress and anxiety scores. Focus on creating a consistent wind-down routine without screens 1 hour before bed, aiming to gradually build toward 7–8 hours of restful sleep.' => 'Hanya tidur 2 jam per malam sangat memperburuk skor stres dan kecemasan Anda. Fokuslah membuat rutinitas menenangkan yang konsisten tanpa layar 1 jam sebelum tidur, bertujuan untuk secara bertahap membangun menuju 7–8 jam tidur nyenyak.',
            'Engage in regular relaxation practices like meditation, yoga, or progressive muscle relaxation. These techniques activate the parasympathetic nervous system and reduce cortisol levels.' => 'Lakukan praktik relaksasi teratur seperti meditasi, yoga, atau relaksasi otot progresif. Teknik ini mengaktifkan sistem saraf parasimpatik dan mengurangi kadar kortisol.',
            'A brief 10-15 minute walk can reset your stress response and improve focus for the afternoon. Natural environments are particularly effective at reducing cortisol.' => 'Jalan singkat 10-15 menit dapat mereset respons stres dan meningkatkan fokus untuk sore hari. Lingkungan alam sangat efektif dalam mengurangi kortisol.',
            'Clearly communicate your working hours to colleagues and clients. Use email signatures and status indicators to reinforce these boundaries.' => 'Komunikasikan jam kerja Anda dengan jelas kepada kolega dan klien. Gunakan tanda tangan email dan indikator status untuk memperkuat batas ini.',
            'Focus on high-impact tasks first and delegate or defer lower-priority items. This reduces cognitive overload and increases sense of accomplishment.' => 'Fokus pada tugas berdampak tinggi terlebih dahulu dan delegasikan atau tunda item prioritas rendah. Ini mengurangi beban kognitif dan meningkatkan rasa pencapaian.',
            'Incorporate stress-reduction techniques like deep breathing, visualization, or brief meditation into your daily routine.' => 'Gabungkan teknik pengurangan stres seperti pernapasan dalam, visualisasi, atau meditasi singkat ke dalam rutinitas harian Anda.',
            'Regular breaks prevent mental fatigue and maintain performance. Use the Pomodoro Technique or similar structured approaches.' => 'Istirahat teratur mencegah kelelahan mental dan menjaga kinerja. Gunakan Teknik Pomodoro atau pendekatan terstruktur serupa.',
            'Dedicate time to activities you enjoy outside of work. Hobbies provide psychological detachment from work stress.' => 'Luangkan waktu untuk aktivitas yang Anda nikmati di luar pekerjaan. Hobi memberikan pelepasan psikologis dari stres kerja.',
            'Deep breathing activates the parasympathetic nervous system. Practice 4-7-8 breathing: inhale 4 seconds, hold 7 seconds, exhale 8 seconds.' => 'Pernapasan dalam mengaktifkan sistem saraf parasimpatik. Praktikkan pernapasan 4-7-8: tarik napas 4 detik, tahan 7 detik, hembuskan 8 detik.',
            'Request a meeting with your manager to discuss workload management. Prepare specific examples of overwhelming tasks and propose solutions.' => 'Minta pertemuan dengan manajer untuk membahas manajemen beban kerja. Siapkan contoh spesifik tugas yang membebani dan ajukan solusi.',
            'Your current balance is working well. Continue protecting your boundaries and prioritizing recovery time.' => 'Keseimbangan Anda saat ini berjalan dengan baik. Lanjutkan melindungi batas Anda dan memprioritaskan waktu pemulihan.',
            'A consistent wake time, even on weekends, regulates your circadian rhythm. Aim to wake up within 30 minutes of your usual time.' => 'Waktu bangun yang konsisten, bahkan di akhir pekan, mengatur ritme sirkadian Anda. Berusaha untuk bangun dalam 30 menit dari waktu biasa Anda.',
            'Experiment with keeping your bedroom cooler and darker. Even small sleep quality improvements benefit cognitive performance.' => 'Eksperimen dengan menjaga kamar tidur lebih sejuk dan gelap. Bahkan peningkatan kecil kualitas tidur bermanfaat untuk kinerja kognitif.',
            'Introducing variety in exercise — yoga, swimming, cycling — keeps motivation high and works different muscle groups.' => 'Memperkenalkan variasi dalam olahraga yoga, berenang, bersepeda menjaga motivasi tinggi dan melatih kelompok otot yang berbeda.',
            'Spend 20 minutes per day learning something unrelated to work. This builds resilience and sense of personal growth.' => 'Luangkan 20 menit per hari untuk belajar sesuatu yang tidak terkait dengan pekerjaan. Ini membangun ketahanan dan rasa pertumbuhan pribadi.',
            'Invest in relationships outside work. Strong social networks are your best long-term protection against burnout.' => 'Investasikan hubungan di luar pekerjaan. Jaringan sosial yang kuat adalah perlindungan terbaik jangka panjang terhadap burnout.',
            'Stay well-hydrated and aim for balanced meals. Good nutrition sustains energy and mood throughout the workday.' => 'Tetap terhidrasi dengan baik dan targetkan makanan seimbang. Nutrisi yang baik menjaga energi dan suasana hati sepanjang hari kerja.',
            'Step away from digital devices after work hours. This helps your mind transition from work mode to recovery mode.' => 'Jauhkan diri dari perangkat digital setelah jam kerja. Ini membantu pikiran Anda bertransisi dari mode kerja ke mode pemulihan.',
            'A dedicated workspace helps separate professional and personal life, reducing spillover stress.' => 'Ruang kerja khusus membantu memisahkan kehidupan profesional dan pribadi, mengurangi stres yang berlebihan.',
            'Block out distraction-free periods for complex tasks. This improves quality and reduces cognitive strain.' => 'Blokir periode tanpa gangguan untuk tugas kompleks. Ini meningkatkan kualitas dan mengurangi tekanan kognitif.',
            'Create rituals like closing your laptop or writing tomorrow priorities. This signals brain it is time to unwind.' => 'Buat ritual seperti menutup laptop atau menulis prioritas besok. Ini memberi sinyal otak bahwa sudah waktunya untuk bersantai.',
            'Writing down things you are grateful for can shift focus from stressors to positives, reducing anxiety.' => 'Menulis hal-hal yang Anda syukuri dapat menggeser fokus dari pemicu stres ke hal positif, mengurangi kecemasan.',
            'Late-day caffeine can disrupt sleep quality. Stop drinking coffee after 2 PM to improve rest.' => 'Kafein di akhir hari dapat mengganggu kualitas tidur. Berhenti minum kopi setelah pukul 14.00 untuk meningkatkan istirahat.',
            'Every 60 minutes, look away from screens for 20 seconds. This reduces eye strain and mental fatigue.' => 'Setiap 60 menit, lihat ke luar layar selama 20 detik. Ini mengurangi ketegangan mata dan kelelahan mental.',
            'Mentors provide guidance and perspective during challenging times. Schedule monthly catch-ups if possible.' => 'Mentor memberikan bimbingan dan perspektif selama masa-masa menantang. Jadwalkan pertemuan bulanan jika memungkinkan.',
            'Breaking large projects into smaller tasks makes them manageable and reduces feeling of overwhelm.' => 'Memecah proyek besar menjadi tugas-tugas kecil membuatnya lebih mudah dikelola dan mengurangi perasaan kewalahan.',
            'This technique involves tensing and relaxing muscle groups. It reduces physical tension linked to stress.' => 'Teknik ini melibatkan penegangan dan pengenduran kelompok otot. Ini mengurangi ketegangan fisik yang terkait dengan stres.',
            'A consistent morning routine sets a positive tone for the entire day and improves mental clarity.' => 'Rutinitas pagi yang konsisten menetapkan nada positif untuk seluruh hari dan meningkatkan kejernihan mental.',
            'Excessive alcohol disrupts sleep architecture and worsens anxiety. Limit consumption to special occasions.' => 'Alkohol berlebihan mengganggu arsitektur tidur dan memperburuk kecemasan. Batasi konsumsi untuk acara khusus.',
            'Fully focusing on the speaker without planning responses improves relationships and reduces miscommunication.' => 'Sepenuhnya fokus pada pembicara tanpa merencanakan respons meningkatkan hubungan dan mengurangi salah komunikasi.',
            'Clearly define when work ends and personal life begins. Communicate these boundaries to colleagues.' => 'Jelas tentukan kapan kerja berakhir dan kehidupan pribadi dimulai. Komunikasikan batas-batas ini kepada rekan kerja.',
            'Short 2-3 minute breaks every hour maintain focus and prevent cumulative mental fatigue.' => 'Istirahat singkat 2-3 menit setiap jam menjaga fokus dan mencegah kelelahan mental kumulatif.',
            'Tracking stress patterns helps identify triggers and develop targeted coping strategies.' => 'Melacak pola stres membantu mengidentifikasi pemicu dan mengembangkan strategi penanganan yang ditargetkan.',
            'Visualizing successful outcomes reduces anxiety and improves performance in challenging situations.' => 'Membayangkan hasil yang berhasil mengurangi kecemasan dan meningkatkan kinerja dalam situasi menantang.',
            'Temperature, darkness, and noise control significantly affect sleep quality and recovery.' => 'Kontrol suhu, kegelapan, dan kebisingan secara signifikan memengaruhi kualitas tidur dan pemulihan.',
            'Actively shaping your job tasks to match your strengths increases engagement and reduces burnout.' => 'Secara aktif membentuk tugas pekerjaan Anda untuk sesuai dengan kekuatan meningkatkan keterlibatan dan mengurangi burnout.',
            'Recognizing and naming emotions reduces their intensity and helps in managing reactions.' => 'Mengenali dan menamai emosi mengurangi intensitasnya dan membantu dalam mengelola reaksi.',
            'Viewing setbacks as growth opportunities builds psychological resilience and adaptive capacity.' => 'Menatap kemunduran sebagai peluang pertumbuhan membangun ketahanan psikologis dan kapasitas adaptif.',
            'Having people you can rely on during stressful periods provides emotional buffer and practical support.' => 'Memiliki orang yang dapat Anda andalkan selama periode stres menyediakan buffer emosional dan dukungan praktis.',
            'Being kind to yourself during failures reduces self-criticism which amplifies stress and burnout.' => 'Bermurah hati kepada diri sendiri selama kegagalan mengurangi kritik diri yang memperkuat stres dan burnout.',
            'Task-switching reduces efficiency and increases errors. Focus on one task at a time for better quality.' => 'Pergantian tugas mengurangi efisiensi dan meningkatkan kesalahan. Fokus pada satu tugas pada satu waktu untuk kualitas yang lebih baik.',
            'Leaving 5-10 minutes between meetings prevents rushing and allows mental preparation.' => 'Membiarkan 5-10 menit antar meeting mencegah terburu-buru dan memungkinkan persiapan mental.',
            'Build positive workplace relationships to increase your sense of belonging and reduce isolation at work.' => 'Membangun hubungan kerja yang positif untuk meningkatkan rasa memiliki dan mengurangi isolasi di tempat kerja.',
            'Ensure your workstation supports good posture. Physical discomfort contributes to mental fatigue over time.' => 'Pastikan stasiun kerja Anda mendukung postur yang baik. Ketidaknyamanan fisik berkontribusi pada kelelahan mental dari waktu ke waktu.',
            'Even a short daily walk can reduce cortisol levels. Start small and build gradually to 30+ minutes per day.' => ' Bahkan jalan kaki singkat setiap hari dapat mengurangi kadar kortisol. Mulai dari yang kecil dan tingkatkan secara bertahap hingga 30+ menit per hari.',
            'Turn off work notifications after office hours. Psychological detachment from work is essential for mental recovery.' => 'Matikan notifikasi kerja setelah jam kantor. Pelepasan psikologis dari pekerjaan sangat penting untuk pemulihan mental.',
            'Connect with friends or family at least once per week outside of work. Social support is a key buffer against burnout.' => 'Terhubung dengan teman atau keluarga setidaknya sekali per minggu di luar pekerjaan. Dukungan sosial adalah kunci pelindung terhadap burnout.',
            'High caffeine consumption increases anxiety and disrupts sleep. Aim to reduce by one cup per day each week.' => 'Konsumsi kafein yang tinggi meningkatkan kecemasan dan mengganggu tidur. Berusaha kurangi satu cangkir per hari setiap minggu.',
        ];

        return $translations[$description] ?? $description;
    }
}

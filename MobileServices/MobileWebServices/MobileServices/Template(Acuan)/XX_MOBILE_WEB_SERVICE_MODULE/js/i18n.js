import { store } from './store.js';
// Key = bahasa Inggris. Urutan: [id, en, ko] diambil dari tabel STRINGS soal.
const rows = {
  apps:['Aplikasi','Apps','앱'], ascending:['Menaik','Ascending','오름차순'],
  bachelor:['Sarjana','Bachelor','학사 학위'], dark:['Mode Gelap','Dark Mode','다크 모드'],
  deadline:['Tenggat Waktu','Deadline','마감일'], degree:['Jenjang','Degree','학위'],
  descending:['Menurun','Descending','내림차순'], discover:['Lihat','Discover','발견하다'],
  doctoral:['Doktoral','Doctoral','박사 학위'], eligibility:['Kelayakan','Eligibility','적임'],
  female:['Perempuan','Female','여성'], fullName:['Nama Lengkap','Full Name','성명'],
  gender:['Jenis Kelamin','Gender','성별'], home:['Beranda','Home','홈페이지'],
  keyword:['Kata Kunci','Keyword','예어'], langCert:['Sertifikasi Bahasa','Language Certification','언어 자격증'],
  lastEdu:['Pendidikan Terakhir','Last Education','마지막 교육'], latest:['Terbaru','Latest','최신'],
  latestScore:['Nilai Terakhir','Latest Score','최신점수'], light:['Mode Terang','Light Mode','라이트 모드'],
  male:['Laki-Laki','Male','남성'], master:['Magister','Master','석사 학위'],
  myProfile:['Profil Saya','My Profile','내 프로필'], region:['Benua Pilihan','Preferred Region','선호하는 지역'],
  save:['Simpan','Save','저장'], detail:['Detail Beasiswa','Scholarships Detail','장학금 세부 정보'],
  score:['Nilai/IPK','Score/GPA','점수/학점 평균'], search:['Cari','Search','찾다'],
  settings:['Pengaturan','Settings','설정'], sortBy:['Urutan Berdasarakan','Sort by','정렬 기준'],
  system:['Sistem','System','체계'], theme:['Tema','Theme','테마'], wishlist:['Keinginan','Wishlist','욕구'],
  // Teks tambahan buatan sendiri (soal tidak menyediakan terjemahannya)
  language:['Bahasa','Language','언어'], loading:['Memuat…','Loading…','불러오는 중…'],
  noData:['Tidak ada data','No data','데이터 없음'], error:['Gagal memuat','Failed to load','불러오기 실패'],
  emptyWishlist:['Belum ada beasiswa tersimpan. Jelajahi Discover atau Eligibility.','Nothing saved yet. Explore Discover or Eligibility.','저장된 항목이 없습니다.']
};
const IDX = { id:0, en:1, ko:2 };
export const LANGS = ['id','en','ko'];
export const t = k => (rows[k] || [k,k,k])[IDX[store.lang]];

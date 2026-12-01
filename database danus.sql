--
-- PostgreSQL database dump
--

\restrict veUHUGCTf9G8hEeQ4UXF8ImmXewSQ2J40iIrdAS0a5TlfB3WTjkAZnk8MfRhd5T

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-01 19:38:27

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 229 (class 1259 OID 33721)
-- Name: detail_paket; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_paket (
    paket_id integer NOT NULL,
    produk_id integer NOT NULL,
    jumlah_dalam_paket integer DEFAULT 1 NOT NULL,
    CONSTRAINT chk_detailpaket_jumlah CHECK ((jumlah_dalam_paket > 0))
);


ALTER TABLE public.detail_paket OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 33799)
-- Name: detail_pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.detail_pesanan (
    pesanan_id integer NOT NULL,
    paket_id integer NOT NULL,
    jumlah integer NOT NULL,
    harga_satuan numeric(12,2) NOT NULL,
    harga_dasar_satuan numeric(12,2) NOT NULL,
    CONSTRAINT chk_detailpesanan_harga CHECK (((harga_dasar_satuan > (0)::numeric) AND (harga_satuan >= harga_dasar_satuan))),
    CONSTRAINT chk_detailpesanan_jumlah CHECK ((jumlah > 0))
);


ALTER TABLE public.detail_pesanan OWNER TO postgres;

--
-- TOC entry 233 (class 1259 OID 33754)
-- Name: kegiatan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.kegiatan (
    kegiatan_id integer NOT NULL,
    organisasi_id integer NOT NULL,
    kode_kegiatan character varying(10) NOT NULL,
    nama_kegiatan character varying(100) NOT NULL,
    tanggal_mulai date NOT NULL,
    tanggal_selesai date NOT NULL,
    target_dana numeric(12,2) DEFAULT 0 NOT NULL,
    CONSTRAINT chk_kegiatan_tanggal CHECK ((tanggal_selesai >= tanggal_mulai)),
    CONSTRAINT chk_kegiatan_target CHECK ((target_dana >= (0)::numeric))
);


ALTER TABLE public.kegiatan OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 33753)
-- Name: kegiatan_kegiatan_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.kegiatan_kegiatan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.kegiatan_kegiatan_id_seq OWNER TO postgres;

--
-- TOC entry 5170 (class 0 OID 0)
-- Dependencies: 232
-- Name: kegiatan_kegiatan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.kegiatan_kegiatan_id_seq OWNED BY public.kegiatan.kegiatan_id;


--
-- TOC entry 231 (class 1259 OID 33742)
-- Name: organisasi_mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.organisasi_mahasiswa (
    organisasi_id integer NOT NULL,
    nama_organisasi character varying(100) NOT NULL,
    jenis_organisasi character varying(30) NOT NULL
);


ALTER TABLE public.organisasi_mahasiswa OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 33741)
-- Name: organisasi_mahasiswa_organisasi_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.organisasi_mahasiswa_organisasi_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.organisasi_mahasiswa_organisasi_id_seq OWNER TO postgres;

--
-- TOC entry 5171 (class 0 OID 0)
-- Dependencies: 230
-- Name: organisasi_mahasiswa_organisasi_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.organisasi_mahasiswa_organisasi_id_seq OWNED BY public.organisasi_mahasiswa.organisasi_id;


--
-- TOC entry 228 (class 1259 OID 33708)
-- Name: paket_dana_usaha; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.paket_dana_usaha (
    paket_id integer NOT NULL,
    kode_paket character varying(10) NOT NULL,
    nama_paket character varying(100) NOT NULL,
    deskripsi character varying(255),
    harga_jual numeric(12,2) NOT NULL,
    CONSTRAINT chk_paket_harga CHECK ((harga_jual > (0)::numeric))
);


ALTER TABLE public.paket_dana_usaha OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 33707)
-- Name: paket_dana_usaha_paket_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.paket_dana_usaha_paket_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.paket_dana_usaha_paket_id_seq OWNER TO postgres;

--
-- TOC entry 5172 (class 0 OID 0)
-- Dependencies: 227
-- Name: paket_dana_usaha_paket_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.paket_dana_usaha_paket_id_seq OWNED BY public.paket_dana_usaha.paket_id;


--
-- TOC entry 238 (class 1259 OID 33822)
-- Name: pembayaran; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pembayaran (
    pembayaran_id integer NOT NULL,
    pesanan_id integer NOT NULL,
    no_pembayaran character varying(20) NOT NULL,
    tanggal_bayar date DEFAULT CURRENT_DATE NOT NULL,
    jumlah_bayar numeric(12,2) NOT NULL,
    CONSTRAINT chk_pembayaran_jumlah CHECK ((jumlah_bayar > (0)::numeric))
);


ALTER TABLE public.pembayaran OWNER TO postgres;

--
-- TOC entry 237 (class 1259 OID 33821)
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pembayaran_pembayaran_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pembayaran_pembayaran_id_seq OWNER TO postgres;

--
-- TOC entry 5173 (class 0 OID 0)
-- Dependencies: 237
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pembayaran_pembayaran_id_seq OWNED BY public.pembayaran.pembayaran_id;


--
-- TOC entry 235 (class 1259 OID 33778)
-- Name: pesanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pesanan (
    pesanan_id integer NOT NULL,
    kegiatan_id integer NOT NULL,
    no_pesanan character varying(20) NOT NULL,
    tanggal_pesanan date DEFAULT CURRENT_DATE NOT NULL,
    status_pesanan character varying(15) DEFAULT 'diajukan'::character varying NOT NULL,
    CONSTRAINT chk_pesanan_status CHECK (((status_pesanan)::text = ANY ((ARRAY['diajukan'::character varying, 'dikonfirmasi'::character varying, 'dikirim'::character varying, 'selesai'::character varying])::text[])))
);


ALTER TABLE public.pesanan OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 33777)
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pesanan_pesanan_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pesanan_pesanan_id_seq OWNER TO postgres;

--
-- TOC entry 5174 (class 0 OID 0)
-- Dependencies: 234
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pesanan_pesanan_id_seq OWNED BY public.pesanan.pesanan_id;


--
-- TOC entry 222 (class 1259 OID 33630)
-- Name: produk; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produk (
    produk_id integer NOT NULL,
    umkm_id integer NOT NULL,
    kode_produk character varying(15) NOT NULL,
    nama_produk character varying(100) NOT NULL,
    satuan character varying(15) NOT NULL,
    stok integer DEFAULT 0 NOT NULL,
    stok_minimum integer DEFAULT 0 NOT NULL,
    CONSTRAINT chk_produk_stok CHECK ((stok >= 0)),
    CONSTRAINT chk_produk_stokmin CHECK ((stok_minimum >= 0))
);


ALTER TABLE public.produk OWNER TO postgres;

--
-- TOC entry 223 (class 1259 OID 33654)
-- Name: produk_makanan; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produk_makanan (
    produk_id integer NOT NULL,
    tanggal_kadaluarsa date NOT NULL,
    suhu_penyimpanan character varying(30) DEFAULT 'Suhu ruang'::character varying NOT NULL
);


ALTER TABLE public.produk_makanan OWNER TO postgres;

--
-- TOC entry 224 (class 1259 OID 33668)
-- Name: produk_merchandise; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.produk_merchandise (
    produk_id integer NOT NULL,
    ukuran character varying(20) NOT NULL,
    warna character varying(30) NOT NULL
);


ALTER TABLE public.produk_merchandise OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 33629)
-- Name: produk_produk_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.produk_produk_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.produk_produk_id_seq OWNER TO postgres;

--
-- TOC entry 5175 (class 0 OID 0)
-- Dependencies: 221
-- Name: produk_produk_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.produk_produk_id_seq OWNED BY public.produk.produk_id;


--
-- TOC entry 226 (class 1259 OID 33682)
-- Name: riwayat_harga_produk; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.riwayat_harga_produk (
    riwayat_id integer NOT NULL,
    produk_id integer NOT NULL,
    harga_dasar numeric(12,2) NOT NULL,
    persentase_komisi numeric(5,2) DEFAULT 0 NOT NULL,
    tanggal_berlaku date DEFAULT CURRENT_DATE NOT NULL,
    CONSTRAINT chk_riwayat_dasar CHECK ((harga_dasar > (0)::numeric)),
    CONSTRAINT chk_riwayat_komisi CHECK ((persentase_komisi >= (0)::numeric))
);


ALTER TABLE public.riwayat_harga_produk OWNER TO postgres;

--
-- TOC entry 225 (class 1259 OID 33681)
-- Name: riwayat_harga_produk_riwayat_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.riwayat_harga_produk_riwayat_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.riwayat_harga_produk_riwayat_id_seq OWNER TO postgres;

--
-- TOC entry 5176 (class 0 OID 0)
-- Dependencies: 225
-- Name: riwayat_harga_produk_riwayat_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.riwayat_harga_produk_riwayat_id_seq OWNED BY public.riwayat_harga_produk.riwayat_id;


--
-- TOC entry 220 (class 1259 OID 33621)
-- Name: umkm_mitra; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.umkm_mitra (
    umkm_id integer NOT NULL,
    nama_usaha character varying(100) NOT NULL,
    alamat character varying(255),
    no_telp character varying(20),
    kategori_usaha character varying(50),
    CONSTRAINT chk_umkm_kategori CHECK (((kategori_usaha)::text = ANY ((ARRAY['Makanan'::character varying, 'Minuman'::character varying, 'Merchandise'::character varying])::text[])))
);


ALTER TABLE public.umkm_mitra OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 33620)
-- Name: umkm_mitra_umkm_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.umkm_mitra_umkm_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.umkm_mitra_umkm_id_seq OWNER TO postgres;

--
-- TOC entry 5177 (class 0 OID 0)
-- Dependencies: 219
-- Name: umkm_mitra_umkm_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.umkm_mitra_umkm_id_seq OWNED BY public.umkm_mitra.umkm_id;


--
-- TOC entry 4918 (class 2604 OID 33757)
-- Name: kegiatan kegiatan_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan ALTER COLUMN kegiatan_id SET DEFAULT nextval('public.kegiatan_kegiatan_id_seq'::regclass);


--
-- TOC entry 4917 (class 2604 OID 33745)
-- Name: organisasi_mahasiswa organisasi_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.organisasi_mahasiswa ALTER COLUMN organisasi_id SET DEFAULT nextval('public.organisasi_mahasiswa_organisasi_id_seq'::regclass);


--
-- TOC entry 4915 (class 2604 OID 33711)
-- Name: paket_dana_usaha paket_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paket_dana_usaha ALTER COLUMN paket_id SET DEFAULT nextval('public.paket_dana_usaha_paket_id_seq'::regclass);


--
-- TOC entry 4923 (class 2604 OID 33825)
-- Name: pembayaran pembayaran_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran ALTER COLUMN pembayaran_id SET DEFAULT nextval('public.pembayaran_pembayaran_id_seq'::regclass);


--
-- TOC entry 4920 (class 2604 OID 33781)
-- Name: pesanan pesanan_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan ALTER COLUMN pesanan_id SET DEFAULT nextval('public.pesanan_pesanan_id_seq'::regclass);


--
-- TOC entry 4908 (class 2604 OID 33633)
-- Name: produk produk_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk ALTER COLUMN produk_id SET DEFAULT nextval('public.produk_produk_id_seq'::regclass);


--
-- TOC entry 4912 (class 2604 OID 33685)
-- Name: riwayat_harga_produk riwayat_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.riwayat_harga_produk ALTER COLUMN riwayat_id SET DEFAULT nextval('public.riwayat_harga_produk_riwayat_id_seq'::regclass);


--
-- TOC entry 4907 (class 2604 OID 33624)
-- Name: umkm_mitra umkm_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.umkm_mitra ALTER COLUMN umkm_id SET DEFAULT nextval('public.umkm_mitra_umkm_id_seq'::regclass);


--
-- TOC entry 5155 (class 0 OID 33721)
-- Dependencies: 229
-- Data for Name: detail_paket; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detail_paket (paket_id, produk_id, jumlah_dalam_paket) FROM stdin;
1	1	2
1	5	1
1	3	1
2	5	2
2	6	2
3	3	1
3	4	1
3	2	1
4	8	1
4	10	1
4	12	1
5	1	1
5	7	1
5	4	1
6	9	1
6	11	1
\.


--
-- TOC entry 5162 (class 0 OID 33799)
-- Dependencies: 236
-- Data for Name: detail_pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.detail_pesanan (pesanan_id, paket_id, jumlah, harga_satuan, harga_dasar_satuan) FROM stdin;
1	1	80	28400.00	24000.00
1	3	80	39900.00	34000.00
2	1	150	29120.00	24600.00
2	5	100	17760.00	14800.00
3	2	60	40250.00	35000.00
3	5	60	17760.00	14800.00
4	3	100	39900.00	34000.00
4	4	40	105850.00	91000.00
5	6	50	99000.00	85000.00
5	4	30	105850.00	91000.00
6	1	40	29120.00	24600.00
\.


--
-- TOC entry 5159 (class 0 OID 33754)
-- Dependencies: 233
-- Data for Name: kegiatan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.kegiatan (kegiatan_id, organisasi_id, kode_kegiatan, nama_kegiatan, tanggal_mulai, tanggal_selesai, target_dana) FROM stdin;
1	2	KEG-01	Seminar Nasional Statistika	2026-10-10	2026-10-10	5000000.00
2	3	KEG-01	Lomba Pemrograman Mahasiswa	2026-12-05	2026-12-06	8000000.00
3	1	KEG-01	Bakti Sosial	2026-11-28	2026-11-28	3000000.00
4	4	KEG-01	Konser Amal Paduan Suara	2026-12-12	2026-12-12	6000000.00
5	5	KEG-01	Masa Perkenalan Fakultas	2026-10-18	2026-10-19	10000000.00
6	2	KEG-02	Pelatihan Analisis Data	2026-12-19	2026-12-19	4000000.00
\.


--
-- TOC entry 5157 (class 0 OID 33742)
-- Dependencies: 231
-- Data for Name: organisasi_mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.organisasi_mahasiswa (organisasi_id, nama_organisasi, jenis_organisasi) FROM stdin;
1	BEM SSMI	BEM
2	Himpunan Profesi Gamma Sigma Beta	Himpunan Profesi
3	Himpunan Mahasiswa Ilmu Komputer 	Himpunan Profesi
4	UKM Paduan Suara	UKM
5	Panitia Masa Perkenalan Fakultas	Kepanitiaan
\.


--
-- TOC entry 5154 (class 0 OID 33708)
-- Dependencies: 228
-- Data for Name: paket_dana_usaha; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.paket_dana_usaha (paket_id, kode_paket, nama_paket, deskripsi, harga_jual) FROM stdin;
1	PKT-01	Paket Snack Hemat	2 risoles, 1 keripik singkong, 1 kopi susu	29120.00
2	PKT-02	Paket Keripik Duo	2 keripik singkong dan 2 keripik pisang	40250.00
3	PKT-03	Paket Minuman Seminar	Kopi susu, teh tarik, dan brownies	39900.00
4	PKT-04	Paket Merch Panitia	Kaos hitam, totebag polos, dan stiker	105850.00
5	PKT-05	Paket Gathering	Risoles, pastel, dan teh tarik	17760.00
6	PKT-06	Paket Kaos dan Totebag	Kaos putih dan totebag sablon logo	99000.00
\.


--
-- TOC entry 5164 (class 0 OID 33822)
-- Dependencies: 238
-- Data for Name: pembayaran; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pembayaran (pembayaran_id, pesanan_id, no_pembayaran, tanggal_bayar, jumlah_bayar) FROM stdin;
1	1	BYR-2026-001	2026-09-29	2000000.00
2	1	BYR-2026-002	2026-10-08	3464000.00
3	2	BYR-2026-003	2026-10-06	3000000.00
4	2	BYR-2026-004	2026-10-16	3144000.00
5	3	BYR-2026-005	2026-11-03	1500000.00
6	4	BYR-2026-006	2026-11-06	2000000.00
\.


--
-- TOC entry 5161 (class 0 OID 33778)
-- Dependencies: 235
-- Data for Name: pesanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pesanan (pesanan_id, kegiatan_id, no_pesanan, tanggal_pesanan, status_pesanan) FROM stdin;
1	1	PSN-2026-001	2026-09-28	selesai
2	5	PSN-2026-002	2026-10-05	selesai
3	3	PSN-2026-003	2026-11-02	dikirim
4	2	PSN-2026-004	2026-11-05	dikonfirmasi
5	4	PSN-2026-005	2026-11-10	diajukan
6	6	PSN-2026-006	2026-11-12	diajukan
\.


--
-- TOC entry 5148 (class 0 OID 33630)
-- Dependencies: 222
-- Data for Name: produk; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produk (produk_id, umkm_id, kode_produk, nama_produk, satuan, stok, stok_minimum) FROM stdin;
1	1	DBL-01	Risoles Mayo	pcs	200	50
2	1	DBL-02	Brownies Kukus	box	120	30
3	2	KKN-01	Kopi Susu Botol 250ml	botol	150	40
4	2	KKN-02	Teh Tarik Botol 250ml	botol	100	40
5	3	KSB-01	Keripik Singkong Balado	bungkus	180	50
6	3	KSB-02	Keripik Pisang Cokelat	bungkus	25	40
7	1	DBL-03	Pastel Isi Ayam	pcs	90	30
8	4	KK-01	Kaos Almamater Hitam	pcs	60	20
9	4	KK-02	Kaos Panitia Putih	pcs	80	20
10	5	THL-01	Totebag Kanvas Polos	pcs	100	30
11	5	THL-02	Totebag Sablon Logo	pcs	15	25
12	4	KK-03	Stiker Vinyl Set	set	200	50
13	1	DBR-04	Lemper Ayam	pcs	60	20
\.


--
-- TOC entry 5149 (class 0 OID 33654)
-- Dependencies: 223
-- Data for Name: produk_makanan; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produk_makanan (produk_id, tanggal_kadaluarsa, suhu_penyimpanan) FROM stdin;
1	2026-12-05	Dingin 2-8 C
2	2026-12-10	Suhu ruang
3	2026-12-20	Dingin 2-8 C
4	2026-12-22	Dingin 2-8 C
5	2027-03-15	Suhu ruang
6	2027-02-28	Suhu ruang
7	2026-12-03	Dingin 2-8 C
13	2026-12-30	Suhu ruang
\.


--
-- TOC entry 5150 (class 0 OID 33668)
-- Dependencies: 224
-- Data for Name: produk_merchandise; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.produk_merchandise (produk_id, ukuran, warna) FROM stdin;
8	S-XXL	Hitam
9	S-XXL	Putih
10	35x40 cm	Krem
11	35x40 cm	Hijau
12	10x15 cm	Warna-warni
\.


--
-- TOC entry 5152 (class 0 OID 33682)
-- Dependencies: 226
-- Data for Name: riwayat_harga_produk; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.riwayat_harga_produk (riwayat_id, produk_id, harga_dasar, persentase_komisi, tanggal_berlaku) FROM stdin;
1	1	3500.00	20.00	2026-08-01
2	1	3800.00	20.00	2026-10-01
3	2	18000.00	15.00	2026-08-01
4	3	9000.00	20.00	2026-08-01
5	4	7000.00	20.00	2026-08-01
6	5	8000.00	15.00	2026-08-01
7	6	9000.00	15.00	2026-08-01
8	6	9500.00	15.00	2026-10-15
9	7	4000.00	20.00	2026-08-01
10	8	65000.00	15.00	2026-08-01
11	8	67000.00	15.00	2026-10-20
12	9	60000.00	15.00	2026-08-01
13	10	18000.00	20.00	2026-08-01
14	11	25000.00	20.00	2026-08-01
15	12	6000.00	20.00	2026-08-01
\.


--
-- TOC entry 5146 (class 0 OID 33621)
-- Dependencies: 220
-- Data for Name: umkm_mitra; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.umkm_mitra (umkm_id, nama_usaha, alamat, no_telp, kategori_usaha) FROM stdin;
1	Dapur Bu Lilis	Jl. Raya Dramaga No. 12, Bogor	081234560001	Makanan
2	Kopi Kampus Nusantara	Jl. Babakan Raya No. 7, Bogor	081234560002	Minuman
3	Keripik Sehat Bogor	Jl. Babakan Tengah No. 20, Bogor	081234560003	Makanan
4	Kreasi Kaos	Jl. Cibanteng No. 164, Bogor	081234560004	Merchandise
5	Totebag Hijau Lestari	Jl. Raya Dramaga No. 91, Bogor	081234560005	Merchandise
\.


--
-- TOC entry 5178 (class 0 OID 0)
-- Dependencies: 232
-- Name: kegiatan_kegiatan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.kegiatan_kegiatan_id_seq', 7, true);


--
-- TOC entry 5179 (class 0 OID 0)
-- Dependencies: 230
-- Name: organisasi_mahasiswa_organisasi_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.organisasi_mahasiswa_organisasi_id_seq', 6, true);


--
-- TOC entry 5180 (class 0 OID 0)
-- Dependencies: 227
-- Name: paket_dana_usaha_paket_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.paket_dana_usaha_paket_id_seq', 7, true);


--
-- TOC entry 5181 (class 0 OID 0)
-- Dependencies: 237
-- Name: pembayaran_pembayaran_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pembayaran_pembayaran_id_seq', 7, true);


--
-- TOC entry 5182 (class 0 OID 0)
-- Dependencies: 234
-- Name: pesanan_pesanan_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pesanan_pesanan_id_seq', 7, true);


--
-- TOC entry 5183 (class 0 OID 0)
-- Dependencies: 221
-- Name: produk_produk_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.produk_produk_id_seq', 15, true);


--
-- TOC entry 5184 (class 0 OID 0)
-- Dependencies: 225
-- Name: riwayat_harga_produk_riwayat_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.riwayat_harga_produk_riwayat_id_seq', 16, true);


--
-- TOC entry 5185 (class 0 OID 0)
-- Dependencies: 219
-- Name: umkm_mitra_umkm_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.umkm_mitra_umkm_id_seq', 6, true);


--
-- TOC entry 4960 (class 2606 OID 33730)
-- Name: detail_paket detail_paket_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_paket
    ADD CONSTRAINT detail_paket_pkey PRIMARY KEY (paket_id, produk_id);


--
-- TOC entry 4979 (class 2606 OID 33810)
-- Name: detail_pesanan detail_pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT detail_pesanan_pkey PRIMARY KEY (pesanan_id, paket_id);


--
-- TOC entry 4968 (class 2606 OID 33769)
-- Name: kegiatan kegiatan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan
    ADD CONSTRAINT kegiatan_pkey PRIMARY KEY (kegiatan_id);


--
-- TOC entry 4963 (class 2606 OID 33752)
-- Name: organisasi_mahasiswa organisasi_mahasiswa_nama_organisasi_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.organisasi_mahasiswa
    ADD CONSTRAINT organisasi_mahasiswa_nama_organisasi_key UNIQUE (nama_organisasi);


--
-- TOC entry 4965 (class 2606 OID 33750)
-- Name: organisasi_mahasiswa organisasi_mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.organisasi_mahasiswa
    ADD CONSTRAINT organisasi_mahasiswa_pkey PRIMARY KEY (organisasi_id);


--
-- TOC entry 4956 (class 2606 OID 33720)
-- Name: paket_dana_usaha paket_dana_usaha_kode_paket_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paket_dana_usaha
    ADD CONSTRAINT paket_dana_usaha_kode_paket_key UNIQUE (kode_paket);


--
-- TOC entry 4958 (class 2606 OID 33718)
-- Name: paket_dana_usaha paket_dana_usaha_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.paket_dana_usaha
    ADD CONSTRAINT paket_dana_usaha_pkey PRIMARY KEY (paket_id);


--
-- TOC entry 4984 (class 2606 OID 33836)
-- Name: pembayaran pembayaran_no_pembayaran_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_no_pembayaran_key UNIQUE (no_pembayaran);


--
-- TOC entry 4986 (class 2606 OID 33834)
-- Name: pembayaran pembayaran_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT pembayaran_pkey PRIMARY KEY (pembayaran_id);


--
-- TOC entry 4975 (class 2606 OID 33793)
-- Name: pesanan pesanan_no_pesanan_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_no_pesanan_key UNIQUE (no_pesanan);


--
-- TOC entry 4977 (class 2606 OID 33791)
-- Name: pesanan pesanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT pesanan_pkey PRIMARY KEY (pesanan_id);


--
-- TOC entry 4948 (class 2606 OID 33662)
-- Name: produk_makanan produk_makanan_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk_makanan
    ADD CONSTRAINT produk_makanan_pkey PRIMARY KEY (produk_id);


--
-- TOC entry 4950 (class 2606 OID 33675)
-- Name: produk_merchandise produk_merchandise_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk_merchandise
    ADD CONSTRAINT produk_merchandise_pkey PRIMARY KEY (produk_id);


--
-- TOC entry 4944 (class 2606 OID 33646)
-- Name: produk produk_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT produk_pkey PRIMARY KEY (produk_id);


--
-- TOC entry 4952 (class 2606 OID 33696)
-- Name: riwayat_harga_produk riwayat_harga_produk_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.riwayat_harga_produk
    ADD CONSTRAINT riwayat_harga_produk_pkey PRIMARY KEY (riwayat_id);


--
-- TOC entry 4940 (class 2606 OID 33628)
-- Name: umkm_mitra umkm_mitra_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.umkm_mitra
    ADD CONSTRAINT umkm_mitra_pkey PRIMARY KEY (umkm_id);


--
-- TOC entry 4970 (class 2606 OID 33771)
-- Name: kegiatan uq_kegiatan_kode; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan
    ADD CONSTRAINT uq_kegiatan_kode UNIQUE (organisasi_id, kode_kegiatan);


--
-- TOC entry 4946 (class 2606 OID 33648)
-- Name: produk uq_produk_kode; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT uq_produk_kode UNIQUE (umkm_id, kode_produk);


--
-- TOC entry 4954 (class 2606 OID 33698)
-- Name: riwayat_harga_produk uq_riwayat_tanggal; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.riwayat_harga_produk
    ADD CONSTRAINT uq_riwayat_tanggal UNIQUE (produk_id, tanggal_berlaku);


--
-- TOC entry 4961 (class 1259 OID 33846)
-- Name: idx_detailpaket_produk; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detailpaket_produk ON public.detail_paket USING btree (produk_id);


--
-- TOC entry 4980 (class 1259 OID 33851)
-- Name: idx_detailpesanan_paket; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_detailpesanan_paket ON public.detail_pesanan USING btree (paket_id);


--
-- TOC entry 4966 (class 1259 OID 33847)
-- Name: idx_kegiatan_nama; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_kegiatan_nama ON public.kegiatan USING btree (nama_kegiatan);


--
-- TOC entry 4981 (class 1259 OID 33852)
-- Name: idx_pembayaran_pesanan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pembayaran_pesanan ON public.pembayaran USING btree (pesanan_id);


--
-- TOC entry 4982 (class 1259 OID 33853)
-- Name: idx_pembayaran_tanggal; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pembayaran_tanggal ON public.pembayaran USING btree (tanggal_bayar);


--
-- TOC entry 4971 (class 1259 OID 33848)
-- Name: idx_pesanan_kegiatan; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pesanan_kegiatan ON public.pesanan USING btree (kegiatan_id);


--
-- TOC entry 4972 (class 1259 OID 33850)
-- Name: idx_pesanan_status; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pesanan_status ON public.pesanan USING btree (status_pesanan);


--
-- TOC entry 4973 (class 1259 OID 33849)
-- Name: idx_pesanan_tanggal; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_pesanan_tanggal ON public.pesanan USING btree (tanggal_pesanan);


--
-- TOC entry 4941 (class 1259 OID 33844)
-- Name: idx_produk_nama; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_produk_nama ON public.produk USING btree (nama_produk);


--
-- TOC entry 4942 (class 1259 OID 33845)
-- Name: idx_produk_stok; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_produk_stok ON public.produk USING btree (stok);


--
-- TOC entry 4938 (class 1259 OID 33843)
-- Name: idx_umkm_nama; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_umkm_nama ON public.umkm_mitra USING btree (nama_usaha);


--
-- TOC entry 4991 (class 2606 OID 33731)
-- Name: detail_paket fk_detailpaket_paket; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_paket
    ADD CONSTRAINT fk_detailpaket_paket FOREIGN KEY (paket_id) REFERENCES public.paket_dana_usaha(paket_id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4992 (class 2606 OID 33736)
-- Name: detail_paket fk_detailpaket_produk; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_paket
    ADD CONSTRAINT fk_detailpaket_produk FOREIGN KEY (produk_id) REFERENCES public.produk(produk_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4995 (class 2606 OID 33816)
-- Name: detail_pesanan fk_detailpesanan_paket; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT fk_detailpesanan_paket FOREIGN KEY (paket_id) REFERENCES public.paket_dana_usaha(paket_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4996 (class 2606 OID 33811)
-- Name: detail_pesanan fk_detailpesanan_pesanan; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.detail_pesanan
    ADD CONSTRAINT fk_detailpesanan_pesanan FOREIGN KEY (pesanan_id) REFERENCES public.pesanan(pesanan_id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4993 (class 2606 OID 33772)
-- Name: kegiatan fk_kegiatan_organisasi; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.kegiatan
    ADD CONSTRAINT fk_kegiatan_organisasi FOREIGN KEY (organisasi_id) REFERENCES public.organisasi_mahasiswa(organisasi_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4988 (class 2606 OID 33663)
-- Name: produk_makanan fk_makanan_produk; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk_makanan
    ADD CONSTRAINT fk_makanan_produk FOREIGN KEY (produk_id) REFERENCES public.produk(produk_id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4989 (class 2606 OID 33676)
-- Name: produk_merchandise fk_merch_produk; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk_merchandise
    ADD CONSTRAINT fk_merch_produk FOREIGN KEY (produk_id) REFERENCES public.produk(produk_id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- TOC entry 4997 (class 2606 OID 33837)
-- Name: pembayaran fk_pembayaran_pesanan; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pembayaran
    ADD CONSTRAINT fk_pembayaran_pesanan FOREIGN KEY (pesanan_id) REFERENCES public.pesanan(pesanan_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4994 (class 2606 OID 33794)
-- Name: pesanan fk_pesanan_kegiatan; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pesanan
    ADD CONSTRAINT fk_pesanan_kegiatan FOREIGN KEY (kegiatan_id) REFERENCES public.kegiatan(kegiatan_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4987 (class 2606 OID 33649)
-- Name: produk fk_produk_umkm; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.produk
    ADD CONSTRAINT fk_produk_umkm FOREIGN KEY (umkm_id) REFERENCES public.umkm_mitra(umkm_id) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- TOC entry 4990 (class 2606 OID 33699)
-- Name: riwayat_harga_produk fk_riwayat_produk; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.riwayat_harga_produk
    ADD CONSTRAINT fk_riwayat_produk FOREIGN KEY (produk_id) REFERENCES public.produk(produk_id) ON UPDATE CASCADE ON DELETE RESTRICT;


-- Completed on 2026-12-01 19:38:28

--
-- PostgreSQL database dump complete
--

\unrestrict veUHUGCTf9G8hEeQ4UXF8ImmXewSQ2J40iIrdAS0a5TlfB3WTjkAZnk8MfRhd5T


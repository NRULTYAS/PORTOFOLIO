<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Portfolio Controller
 *
 * Seluruh data portofolio disimpan di method _portfolio_data()
 * agar mudah diubah langsung tanpa database.
 */
class Portfolio extends CI_Controller {

	public function index()
	{
		$data = $this->_portfolio_data();
		$this->load->view('portfolio/layout', $data);
	}

	/**
	 * Pusat data portofolio personal.
	 * Edit bagian-bagian di bawah ini sesuai data pribadimu.
	 */
	private function _portfolio_data()
	{
		return array(
			// Access key Web3Forms untuk form kontak (tempel access key aslimu di sini)
			'web3forms_key' => 'ISI_ACCESS_KEY_DI_SINI',

			// 1. IDENTITAS & PROFIL (ganti 'Nurul Setianingtyas Raharjo' dan 'email' sesuai data asli)
			'profile' => array(
				'brand'           => 'Nurul Setianingtyas Raharjo',
				'name'            => 'Nurul Setianingtyas Raharjo',
				'roles'           => array(
					'Frontend Developer',
					'Web Enthusiast',
					'Problem Solver',
				),
				'tagline'         => 'Frontend Developer yang suka membangun tampilan web yang rapi, responsif, dan mudah digunakan.',
				'location'        => 'Bandung, Jawa Barat',
				'availability'    => 'Berbasis di Bandung, Jawa Barat',
				'experience_note' => '4 Tahun Belajar & Berkarya Selama Kuliah',
				'bio'             => 'Saya adalah seorang Frontend Developer berbasis di Bandung, Jawa Barat. Selama 4 tahun masa kuliah, saya aktif belajar dan membangun berbagai proyek web maupun aplikasi mobile sederhana dengan perhatian pada kerapian kode dan kenyamanan pengguna.',
				'bio_extra'       => 'Saya terus mengasah kemampuan pengembangan antarmuka web modern yang responsif dan mudah dipelihara, serta terbuka untuk kesempatan magang maupun posisi Frontend Developer.',
				'email'           => 'nurulsetianingtyasraharjo123@gmail.com',
			),

			// 2. STATISTIK / COUNTER (2 item: jumlah proyek & tahun belajar)
			'stats' => array(
				array('value' => 4, 'suffix' => '', 'label' => 'Proyek Selesai'),
				array('value' => 4, 'suffix' => '', 'label' => 'Tahun Belajar'),
			),

			// 3. SKILLS (dikelompokkan per kategori dengan level: Dasar / Menengah / Mahir)
			'skills' => array(
				array(
					'category' => 'Languages',
					'items'    => array(
						array('name' => 'HTML',       'level' => 'Menengah'),
						array('name' => 'CSS',        'level' => 'Menengah'),
						array('name' => 'JavaScript', 'level' => 'Menengah'),
						array('name' => 'PHP',        'level' => 'Menengah'),
						array('name' => 'Java',       'level' => 'Menengah'),
					),
				),
				array(
					'category' => 'Frameworks',
					'items'    => array(
						array('name' => 'Laravel',     'level' => 'Menengah'),
						array('name' => 'CodeIgniter', 'level' => 'Menengah'),
						array('name' => 'Flutter',     'level' => 'Menengah'),
					),
				),
				array(
					'category' => 'Database',
					'items'    => array(
						array('name' => 'MySQL', 'level' => 'Menengah'),
					),
				),
				array(
					'category' => 'Tools & Others',
					'items'    => array(
						array('name' => 'Git',                'level' => 'Dasar'),
						array('name' => 'Visual Studio Code', 'level' => 'Menengah'),
					),
				),
			),

			// 4. DAFTAR 4 PROYEK (ganti title, summary, tech, demo_url, & repo_url)
			'projects' => array(
				array(
					'title'    => 'Traditional Indonesian Snacks E-Commerce – Content-Based Filtering & UCD',
					'category' => 'Web',
					'image'    => 'assets/img/Gambar1.jpg',
					'summary'  => 'An Indonesian traditional snack ordering system featuring personalized product recommendations using Content-Based Filtering and a user-centered design approach.',
					'tech'     => array('PHP', 'CSS', 'JavaScript'),
					'demo_url' => '#contact',
					'repo_url' => 'https://github.com/NRULTYAS/NINGNONG2.git',
				),
				array(
					'title'    => 'Training Registration Management System – PT Techno Multi Utama',
					'category' => 'Web',
					'image'    => 'assets/img/Gambar2.jpg',
					'summary'  => 'A web-based training registration system designed to simplify participant registration and training management at PT Techno Multi Utama.',
					'tech'     => array('PHP', 'CodeIgniter', 'MySQL'),
					'demo_url' => '#contact',
					'repo_url' => 'https://github.com/NRULTYAS/TMU-FINAL.git',
				),
				array(
					'title'    => 'School Profile Website – SDN Kertajaya 1 Padalarang',
					'category' => 'Web',
					'image'    => 'assets/img/Gambar3.jpg',
					'summary'  => 'A school profile website providing information about SDN Kertajaya 1, including school profiles, activities, and educational information.',
					'tech'     => array('Laravel', 'MySQL', 'CSS'),
					'demo_url' => '#contact',
					'repo_url' => 'https://github.com/NRULTYAS/NRULTYAS.github.io.git',
				),
				array(
					'title'    => 'Autovista – Car Showroom Website',
					'category' => 'Web',
					'image'    => 'assets/img/Gambar4.jpg',
					'summary'  => 'A web-based car showroom platform designed to showcase vehicle collections, specifications, and details through an interactive browsing experience.',
					'tech'     => array('PHP', 'MySQL', 'JavaScript'),
					'demo_url' => '#contact',
					'repo_url' => 'https://github.com/NRULTYAS/autovista-showroom.git',
				),
			),

			// 5. TAUTAN SOSIAL MEDIA & KONTAK (ganti handle & url sesuai akun aslimu)
			'socials' => array(
				array('label' => 'GitHub',    'handle' => '@NRULTYAS_',            'url' => 'https://github.com/NRULTYAS',      'icon' => 'github'),
				array('label' => 'LinkedIn',  'handle' => 'in/nurulsetianingtyas',          'url' => 'https://www.linkedin.com/in/nurulsetianingtyas/', 'icon' => 'linkedin'),
				array('label' => 'Instagram', 'handle' => '@nrultyasr_',            'url' => 'https://instagram.com/nrultyasr_',   'icon' => 'instagram'),
				array('label' => 'Email',     'handle' => 'nurulsetianingtyasraharjo123@gmai.com','url' => 'mailto:nurulsetianingtyasraharjo123@gmai.com',    'icon' => 'email'),
			),
		);
	}
}

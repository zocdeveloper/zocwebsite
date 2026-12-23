<?php
/**
 * Sample course data: the PMP course.
 *
 * @package Zoctech\Theme
 */

declare( strict_types = 1 );

namespace Zoctech\Theme\Modules\Course;

/**
 * Class CourseSample
 *
 * The PMP course page content in the course data shape (sections → fields, see zoctech-core's Course\Schema). It feeds
 * the "PMP Course Page" pattern and is what a new Course starts with in wp-admin, so every new course opens with the full
 * layout filled in, ready to edit.
 *
 * @since 1.1.124
 */
final class CourseSample {

	/**
	 * The sample data.
	 *
	 * @since 1.1.124
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function data(): array {
		$img = static fn ( string $file ): string => get_theme_file_uri( 'assets/images/zoc/v2/' . $file );

		$benefit = [
			'title' => 'Boardroom-Level Expertise',
			'text'  => 'Acquire the strategic knowledge to provide direction on cybersecurity to the external executives.',
		];

		$testimonial = [
			'quote'    => 'Our Online Doctorate in Business Administration (DBA) program is designed for senior professionals and executives looking to advance',
			'name'     => 'Dr. Ayathur R.',
			'role'     => 'Chief Information Officer | Enterprise Technology | Saudi',
			'linkedin' => 'https://www.linkedin.com/',
		];

		// Free Unsplash photos; credits in assets/images/zoc/programs/CREDITS.md.
		$photo   = static fn ( string $file ): string => get_theme_file_uri( 'assets/images/zoc/programs/' . $file );
		$related = [];
		foreach ( [
			[ 'Digital Transformation', 'digital-transformation.webp' ],
			[ 'Cybersecurity', 'cybersecurity.webp' ],
			[ 'Project Management', 'project-management.webp' ],
			[ 'Artificial Intelligence', 'artificial-intelligence.webp' ],
			[ 'Business Analytics', 'business-analytics.webp' ],
		] as [ $name, $file ] ) {
			$related[] = [
				'badge'     => 'DBA',
				'label'     => 'Doctorate in ' . $name,
				'image'     => $photo( $file ),
				'url'       => '/programs/doctorate-digital-transformation/',
				'apply_url' => '',
			];
		}

		$skills = [ 'Problem-Solving', 'Budget Planning', 'Conflict Resolution', 'Customer Service', 'Operations', 'Management', 'Project Risk Assessment', 'Risk Management', 'Team Building', 'Leadership' ];

		return [
			'hero'         => [
				'title'          => 'PMP (Project Management Professional) Certification Training Course',
				'enrolled'       => '8,950+ Enrolled',
				'rating'         => '4.9/5 Rating',
				'lead'           => 'Experience learning that delivers results. We\'re disrupting the way you learn new',
				'checks'         => [
					'Get 200+ prompts, tools, guides, and templates to accelerate your career',
					'Interactive exercises and best practices for immediate skill application',
					'Build a real-world project portfolio and showcase your Gen AI expertise',
				],
				'advisor_label'  => 'Speak to Advisor',
				'brochure_label' => 'Download Brochure',
				'brochure_url'   => '/pmp-brochure/',
				'leaders'        => '5000+',
				'leaders_label'  => 'Leaders Supported',
				'bodies'         => 'Training Aligned with Global Certification Bodies',
				'bodies_image'   => $img( 'certs.webp' ),
				'bodies_alt'     => 'Scrum Alliance, ISACA, Project Management Institute, Scrum.org and AWS',
				'bg'             => $img( 'hero-bg.webp' ),
			],
			'overview'     => [
				'eyebrow'         => 'Overview',
				'title_highlight' => 'Key Features',
				'title_rest'      => 'of our PMP Certification Training',
				'features'        => [
					[
						'icon'  => $img( 'feature-1.webp' ),
						'label' => 'Alumni Network:',
						'text'  => 'Worldwide Network of CXOs, Technologists, and Consultants',
					],
					[
						'icon'  => $img( 'feature-2.webp' ),
						'label' => 'Thesis Support:',
						'text'  => 'Full guidance on industry-focused cybersecurity research & dissertation.',
					],
					[
						'icon'  => $img( 'feature-3.webp' ),
						'label' => 'Academic Outcome:',
						'text'  => 'Earn the prestigious ‘Dr.’ prefix and global recognition with an online doctorate in cybersecurity',
					],
					[
						'icon'  => $img( 'feature-4.webp' ),
						'label' => 'Career Outcome:',
						'text'  => 'Improve leadership impact and stabilise career prospects through visibility.',
					],
					[
						'icon'  => $img( 'feature-5.webp' ),
						'label' => 'Career Outcome:',
						'text'  => 'Improve leadership impact and stabilise career prospects through visibility.',
					],
				],
				'form_title'      => 'Enquire Now',
			],
			'fee'          => [
				'title'       => 'PMP® Training Fee',
				'amount'      => 'USD $ 350',
				'note'        => '(Excludes PMI® Exam Fee)',
				'grant_upto'  => 'Up to',
				'grant_pct'   => '15%',
				'grant_label' => 'Training Grant Available',
				'head'        => 'PMP® Career Advancement Grant',
				'text'        => 'Awarded to aspiring and experienced project leaders based on project delivery track record, leadership scope, and PMI® exam readiness. Includes mandatory 35 Contact Hours.',
				'button'      => 'Check Your Eligibility',
				'bg'          => $img( 'fee-bg.webp' ),
			],
			'eligibility'  => [
				'eyebrow'   => 'Eligibility Criteria',
				'title'     => 'PMP Course Requirements',
				'subtitle'  => 'The Doctoral (DBA) program in cybersecurity is designed for experienced',
				'items'     => [
					[
						'icon'  => $img( 'elig-1.webp' ),
						'title' => 'Educational Background',
						'text'  => 'A Master\'s degree (MBA/M.Sc./M.Tech) or equivalent degree in IT, computer science, business, or related field. Applicants with Bachelor\'s degrees and proper career experience can also be considered.',
					],
					[
						'icon'  => $img( 'elig-2.webp' ),
						'title' => 'Professional Experience',
						'text'  => 'Several years of professional experience in IT, security, risk or project roles, with exposure to leading teams or initiatives.',
					],
					[
						'icon'  => $img( 'elig-3.webp' ),
						'title' => 'International Applicants',
						'text'  => 'Applicants from any country are welcome. Proof of English proficiency may be requested where the previous degree was not taught in English.',
					],
					[
						'icon'  => $img( 'elig-4.webp' ),
						'title' => 'Motivation & Leadership Potential',
						'text'  => 'A clear statement of purpose that shows your motivation, your leadership goals and the impact you want to make.',
					],
				],
				'photo'     => $img( 'el-photo.webp' ),
				'photo_alt' => '3.5M+ cybersecurity job openings worldwide. IT Professional → Cybersecurity Specialist → AI & Cloud Security Lead → Cyber Resilience Head → CISO',
			],
			'curriculum'   => [
				'eyebrow'      => 'Curriculum',
				'title'        => 'PMP Course Curriculum',
				'text'         => 'Our course takes at least 35 hours, and we assure you that by the end of the course, we shall prepare you most appropriately in as much as the field of project management is concerned. By the case studies and actual exercises that you are going to go through,',
				'button_label' => 'Download Brochure',
				'brochure_url' => '/pmp-brochure/',
				'terms'        => [
					[
						'label' => 'Term 1:',
						'title' => 'Research foundations + cybersecurity strategy core',
						'text'  => 'Research methods, cybersecurity strategy, security architecture and the foundations of project governance.',
					],
					[
						'label' => 'Term 2:',
						'title' => 'Governance, risk, compliance + data/AI security',
						'text'  => 'Governance frameworks, enterprise risk, compliance programmes and the security of data and AI systems.',
					],
					[
						'label' => 'Term 3:',
						'title' => 'Governance, risk, compliance + data/AI security',
						'text'  => 'Applied research, dissertation planning and leadership of security and project portfolios.',
					],
				],
			],
			'benefits'     => [
				'eyebrow'      => 'Course Benefits',
				'title'        => 'Benefits of enrolling in doctorate in cybersecurity program',
				'subtitle'     => 'The Doctoral (DBA) program in cybersecurity is designed for experienced professionals who aim to combine leadership,',
				'items'        => [
					[ 'icon' => $img( 'ben-3.webp' ) ] + $benefit,
					[ 'icon' => $img( 'ben-1.webp' ) ] + $benefit,
					[ 'icon' => $img( 'ben-2.webp' ) ] + $benefit,
					[ 'icon' => $img( 'ben-3.webp' ) ] + $benefit,
					[ 'icon' => $img( 'ben-1.webp' ) ] + $benefit,
					[ 'icon' => $img( 'ben-2.webp' ) ] + $benefit,
				],
				'button_label' => 'Speak to Advisor',
			],
			'related'      => [
				'eyebrow'  => 'Related Programs',
				'title'    => 'Other Doctorate (DBA) Concentrations',
				'subtitle' => 'IMET Worldwide also provides internationally marketable MBA majors to modern professionals:',
				'links'    => $related,
			],
			'snapshot'     => [
				'eyebrow'      => 'Related Programs',
				'title'        => 'PMP Career Impact Snapshot',
				'subtitle'     => 'Boost Your Career with PMP Certification Course',
				'demand_title' => 'Industry & Job Demand',
				'donut'        => $img( 'snap-donut.webp' ),
				'donut_alt'    => 'Share of PMP jobs by industry: 37%, 27.7%, 18.5%, 9.3% and 4.3%',
				'legend'       => [ 'Information Technology (IT)', 'Construction & Engineering', 'Finance & Banking', 'Healthcare and Biotech', 'Telecommunications' ],
				'shares'       => [ '37', '27.7', '18.5', '9.3', '4.3' ],
				'salary'       => $img( 'snap-bars.webp' ),
				'salary_alt'   => 'Average salary: $100K non-certified, $120K certified professional',
				'salary_bars'  => [
					[
						'label' => 'Non-Certified',
						'value' => '$100K',
					],
					[
						'label' => 'Certified Professional',
						'value' => '$120K',
					],
				],
				'stats'        => [
					[
						'icon'   => $img( 'st-1.webp' ),
						'value'  => '30%',
						'label'  => 'More Job Opportunities',
						'colour' => 'green',
					],
					[
						'icon'   => $img( 'st-2.webp' ),
						'value'  => '25%',
						'label'  => 'Higher Salary',
						'colour' => 'gold',
					],
					[
						'icon'   => $img( 'st-3.webp' ),
						'value'  => '45%',
						'label'  => 'Career Growth',
						'colour' => 'purple',
					],
				],
				'trend_title'  => 'Industry & Job Demand Trends',
				'trend'        => $img( 'trend.webp' ),
				'trend_alt'    => 'Career progression from Entry Level to Project Manager, Program Manager and Program Director: a 25% increase anticipated in project management oriented roles globally by 2027. PMP, CISA, ITIL, Agile.',
				'roles_title'  => 'Top Job Roles',
				'roles'        => [ 'Project Managers', 'Software Engineers', 'Project Engineers / Executives', 'Consultants / IT Heads', 'Associate / Assistant Managers', 'Team Managers / Team Leads', 'Business Analysts' ],
			],
			'learn'        => [
				'eyebrow'       => 'Others Programs',
				'title'         => 'Learn More About the Programs',
				'subtitle'      => 'The most recognized master’s program across the globe is the MBA. It combines business theory and leadership practice, equipping professionals with top management, consulting, and entrepreneurial performance.',
				'skills_tab'    => 'Skills You learn',
				'skills_head'   => "Skills You Will Learn\nIn PMP Certification Training",
				'skills'        => array_map(
					static fn ( string $skill, int $i ): array => [
						'icon' => $img( 'sk-' . ( $i + 1 ) . '.webp' ),
						'text' => $skill,
					],
					$skills,
					array_keys( $skills )
				),
				'who_tab'       => 'Who should do',
				'who_head'      => 'Who Should Do PMP Certification Training',
				'who'           => [ 'Project Managers and Associate Project Managers', 'Team Leaders and Team Members', 'Project Executives and Project Engineers', 'Software Developers and Consultants', 'Anyone who wants to become a project manager' ],
				'exam_tab'      => 'Exam Info',
				'exam_head'     => 'PMP Exam Information',
				'exam'          => [ 'Exam format: multiple choice, multiple response, matching and hotspot questions', 'Number of questions: 180', 'Exam duration: 230 minutes', 'Domains: People, Process and Business Environment', 'Delivery: online proctored or at a test centre' ],
				'takeaway_tab'  => 'Student Take Away',
				'takeaway_head' => 'What You Take Away',
				'takeaway'      => [ '35 contact hours certificate for the PMP application', 'Mock exams and practice questions', 'Templates, tools and study guides', 'Support with your PMP application' ],
			],
			'testimonials' => [
				'eyebrow'  => 'Clients Testimonials',
				'title'    => 'Our Program in PMP Degree Program Testimonials',
				'subtitle' => 'Our clients\' feedback speaks volumes about our dedication and quality. Read through the testimonials from our satisfied',
				'items'    => array_fill( 0, 3, $testimonial ),
				'more_url' => '/testimonials/',
			],
			'about'        => [
				'eyebrow'          => 'About Us',
				'title'            => 'About ZOC Worldwide',
				'text'             => 'At ZOC Learnings, learning goes beyond classrooms: we transform your career story through global mentoring, scholarships, and flexible EMI options. With one-on-one guidance from certified trainers, you prepare with confidence and earn a credential employers recognise worldwide. We also reshape your professional identity, from LinkedIn and articles to PR, podcasts, and personal websites. Guided by expert mentors, you move from simply posting to being recognized, followed, and featured.',
				'ticks'            => [ 'Globally recognized and professionally valued.', 'Issued under an accredited and affiliated framework.', 'Unique ID for easy verification worldwide.', 'Eligible for MHRD, MCA, and Embassy attestation.', 'Highlights your chosen specialization (e.g., Cybersecurity, AI).', 'Symbol of academic excellence and leadership credibility.' ],
				'highlights_title' => 'Our key highlights are:',
				'highlights'       => [ 'Enrich your candidature with a globally recognised PMP® credential', 'Mock exams and practice questions from certified trainers', 'Leadership skills development', 'Enhanced problem-solving skills', 'Public speaking opportunities that enhance your self-branding', 'Global recognition & networking' ],
				'button_label'     => 'About US',
				'button_url'       => '/about-us/',
			],
			'framework'    => [
				'eyebrow'    => 'Course Framework',
				'title'      => 'What is the PMP Framework?',
				'subtitle'   => 'A structured certification roadmap integrating core domains, practical methodologies and exam-readiness support.',
				'stat_value' => '18+',
				'stat_label' => 'Years of Excellence',
				'tag'        => '',
				'cards'      => [
					[
						'icon'      => 'cap',
						'node'      => 'Highlights',
						'title'     => 'Course Highlights',
						'badge'     => '35 Contact Hours',
						'text'      => 'Everything PMI expects from exam preparation, delivered live by experienced instructors.',
						'points'    => "Instructor-led live sessions\nRecordings of every class\nWeekday and weekend batches\nSupport from enquiry to exam day",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
					[
						'icon'      => 'layers',
						'node'      => '5 Processes',
						'title'     => 'Five Process Groups',
						'badge'     => 'Initiating to Closing',
						'text'      => 'The lifecycle every project moves through, from authorisation to formal handover.',
						'points'    => "Initiating: define and authorise\nPlanning: scope, schedule and budget\nExecuting and Monitoring: deliver and control\nClosing: hand over and capture lessons",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
					[
						'icon'      => 'people',
						'node'      => 'People',
						'title'     => 'People Domain',
						'badge'     => '42% of Exam',
						'text'      => 'Lead, motivate and align cross-functional teams to deliver high-value project outcomes.',
						'points'    => "Build and lead high-performing teams\nManage conflict and remove roadblocks\nEngage and align key stakeholders\nMentor and empower team members",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
					[
						'icon'      => 'settings',
						'node'      => 'Process',
						'title'     => 'Process Domain',
						'badge'     => '50% of Exam',
						'text'      => 'The technical side of delivery across predictive, agile and hybrid approaches.',
						'points'    => "Plan scope, schedule, budget and resources\nManage risk, quality and procurement\nSelect the right methodology\nHandle change, issues and closure",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
					[
						'icon'      => 'earth',
						'node'      => 'Business',
						'title'     => 'Business Environment Domain',
						'badge'     => '8% of Exam',
						'text'      => 'Connect every project to organisational strategy, compliance and value.',
						'points'    => "Plan and manage compliance\nEvaluate and deliver benefits\nRespond to external change\nSupport organisational change",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
					[
						'icon'      => 'rocket',
						'node'      => 'Exam Prep',
						'title'     => 'Exam Preparation',
						'badge'     => 'Mock Exams',
						'text'      => 'Structured practice that turns knowledge into exam-day confidence.',
						'points'    => "Full-length timed mock exams\nQuestion-type walkthroughs\nPersonal gap analysis\nFinal revision plan",
						'cta_label' => 'Download Full Syllabus',
						'cta_url'   => '#enquire',
					],
				],
			],
			'blogs'        => [
				'eyebrow'  => 'Blogs',
				'title'    => 'Latest Blogs',
				'subtitle' => 'At ZOC Learnings, learning goes beyond classrooms: we transform your career story through',
				'source'   => 'auto',
				'topic'    => '',
				'posts'    => [
					[
						'title'  => 'When Is the Best Time to Invest in PMP Training and Certification in Canada?',
						'url'    => '/blog/',
						'colour' => 'green',
					],
					[
						'title'  => 'Frequently Asked Questions in a CISA Certified Role Interview',
						'url'    => '/blog/',
						'colour' => 'purple',
					],
					[
						'title'  => 'Top 5 Myths About the PMP Exams',
						'url'    => '/blog/',
						'colour' => 'orange',
					],
				],
			],
			'faq'          => [
				'eyebrow' => 'Frequently Asked Questions (FAQs)',
				'title'   => 'PMP® Training and Certification FAQ\'s',
				'pills'   => [
					[
						'label' => 'About PMP Course',
						'url'   => '#faq',
					],
					[
						'label' => 'General Q&A',
						'url'   => '/faqs/',
					],
					[
						'label' => 'About MBA General Q&A',
						'url'   => '/faqs/',
					],
				],
				'items'   => [
					[
						'question' => 'What is PMP certification?',
						'answer'   => 'PMP is an international certification that proves a professional’s competence in the application of project management processes and techniques in accordance with the PMI.',
					],
					[
						'question' => 'PMP certification by pmi Rejection – How to Prevent It?',
						'answer'   => 'One must be extremely certain that all of the information provided is accurate and complete, that pmp certification eligibility has been satisfied and properly explained, that project objectives and your position have been explained, that enough documentation has been submitted, and that the PMI\'s guidelines and ethical code have been strictly adhered to in order to avoid having the PMP application rejected.',
					],
					[
						'question' => 'What is PMP certification in Canada?',
						'answer'   => 'The globally recognized credential is Any. any pmp certification for construction shows that they are capable of overseeing any project in accordance with PMI. However, the PMP course in Canada is inexpensive,',
					],
					[
						'question' => 'PMP Application Rejection – How to Prevent It',
						'answer'   => 'One must be extremely certain that all of the information provided is accurate and complete, that eligibility has been satisfied and properly explained, that project objectives and your position have been explained, that enough documentation has been submitted, and that the PMI\'s guidelines and ethical code have been strictly adhered to in order to avoid having the project management training online application rejected.',
					],
					[
						'question' => 'Why should I prefer ZOC Learnings for a pmp course Canada?',
						'answer'   => 'With a number of subject matter experts and technical trainers, ZOC has been in the business for 17 years and has implemented comparable programs all over the world. In addition to being traditional faculty, our trainers are highly skilled professionals with years of industry experience in a variety of industries. Since the majority of them have managed various processes or technologies and worked on various projects, they offer real-life experience, and as a result, their training will be realistic.',
					],
				],
			],
		];
	}

	/**
	 * Course names for the enquiry form when there are no published courses (the pattern preview).
	 *
	 * @since 1.1.124
	 *
	 * @return array<int, string>
	 */
	public static function course_names(): array {
		return [ 'PMP Certification Training', 'Prince2 Foundation', 'Prince2 Practitioner', 'Agile Scrum Master', 'CISA', 'CISM' ];
	}
}

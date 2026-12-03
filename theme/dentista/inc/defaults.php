<?php
/**
 * Default (demo) content. Contact details and hero copy can be overridden in
 * the Customizer; Services and Testimonials by adding entries in the admin.
 *
 * Business details, people, reviews, prices and statistics are fictional
 * samples for demonstration only.
 *
 * @package Dentista
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a default value / list.
 *
 * @param string $key Key.
 * @return mixed
 */
function dentista_defaults( $key ) {
	$data = array(
		'phone'           => '(512) 555-0142',
		'email'           => 'hello@dentista.example',
		'address'         => '1200 Congress Ave, Suite 210',
		'city'            => 'Austin, TX 78701',
		'hours_week'      => 'Mon–Thu: 8:00 am – 6:00 pm',
		'hours_fri'       => 'Fri: 8:00 am – 3:00 pm',
		'hours_sat'       => 'Sat: 9:00 am – 1:00 pm (alternating)',
		'hero_title'      => 'Dentistry, <em>unhurried.</em>',
		'hero_text'       => 'A calm, modern practice in downtown Austin for adults and families who would rather not dread the dentist.',
		'booking_label'   => 'Reserve a first visit',

		// Signature chapter: "Your first visit, minute by minute".
		'visit_steps'     => array(
			array(
				'minute'  => 0,
				'label'   => 'Arrive',
				'caption' => 'Room 2 · The lounge · 8:57 am',
				'title'   => 'Arrive to quiet.',
				'text'    => 'No clipboard and no waiting-room TV. Your forms are done online before you come, so the visit starts with tea and a few minutes to settle in.',
				'notes'   => array( 'Paperwork finished before you arrive', 'Tea, water, or nothing at all' ),
			),
			array(
				'minute'  => 5,
				'label'   => 'Comfort',
				'caption' => 'Room 2 · Treatment chair',
				'title'   => 'Tell us how you like it.',
				'text'    => 'Before anything happens, we agree how the visit will go: what you want explained, what helps you relax, and how to stop at any moment.',
				'notes'   => array( 'Noise-cancelling headphones and a weighted blanket', 'Raise a hand and we pause. Every time.' ),
			),
			array(
				'minute'  => 15,
				'label'   => 'Scan',
				'caption' => 'Intraoral scan · Tooth 46',
				'title'   => 'Four minutes. No goop.',
				'text'    => 'A handheld 3D scanner maps every tooth in about four minutes, replacing trays of impression paste. You watch the model build on screen.',
				'notes'   => array( 'Low-dose digital imaging', 'Your scan, explained in plain English' ),
			),
			array(
				'minute'  => 25,
				'label'   => 'Clean',
				'caption' => 'Room 2 · Overhead light on',
				'title'   => 'A clean at your pace.',
				'text'    => 'Gentle ultrasonic cleaning, warm water and short breaks whenever you want them. We tell you what we see as we go, not afterwards.',
				'notes'   => array( 'Numbing gel on request', 'A running commentary, never surprises' ),
			),
			array(
				'minute'  => 50,
				'label'   => 'Plan',
				'caption' => 'Your written plan · Sample',
				'title'   => 'Leave with a plan and a price.',
				'text'    => 'You get a written plan: what’s needed, what can wait, and what it costs after insurance. Before you’re asked to decide anything.',
				'notes'   => array( 'Prices after insurance, in writing', 'No pressure to book on the day' ),
			),
		),

		// 02 — The care menu.
		'services'        => array(
			array(
				'title'    => 'Checkups & cleaning',
				'type'     => 'Preventive',
				'duration' => '60 min',
				'from'     => 'Covered by most PPO',
				'text'     => 'Exam, 3D scan, a gentle clean and a written plan. The visit you just scrolled through.',
				'more'     => array( 'Oral cancer screening and gum check', 'Children’s checkups take about 30 minutes', 'Twice a year for most people' ),
			),
			array(
				'title'    => 'Fillings & repairs',
				'type'     => 'Restorative',
				'duration' => '30–60 min',
				'from'     => 'from $240',
				'text'     => 'Tooth-coloured fillings and bonding, with numbing that has fully worked before we start.',
				'more'     => array( 'We test the numbness and wait if it hasn’t worked', 'Mercury-free materials', 'Most small fillings in a single visit' ),
			),
			array(
				'title'    => 'Whitening',
				'type'     => 'Cosmetic',
				'duration' => '75 min',
				'from'     => '$399',
				'text'     => 'In-chair whitening with a sensitivity-friendly gel, plus custom trays for touch-ups at home.',
				'more'     => array( 'Shade measured before and after', 'Custom take-home trays included', 'Not recommended during pregnancy' ),
			),
			array(
				'title'    => 'Clear aligners',
				'type'     => 'Orthodontic',
				'duration' => '6–14 months',
				'from'     => 'from $4,800',
				'text'     => 'Nearly invisible straightening for teens and adults, planned from your 3D scan.',
				'more'     => array( 'See a simulation of the result before you commit', 'Check-ins every 6–8 weeks', 'Monthly payment plans available' ),
			),
			array(
				'title'    => 'Crowns & implants',
				'type'     => 'Restorative',
				'duration' => '2–4 visits',
				'from'     => 'from $1,300',
				'text'     => 'Porcelain crowns and single-tooth implants, with a written timeline from the first visit.',
				'more'     => array( 'Digital design, no goopy impressions', 'Temporary tooth the same day', 'Itemised costs before any work begins' ),
			),
			array(
				'title'    => 'Kids & family',
				'type'     => 'Family',
				'duration' => '30 min',
				'from'     => 'Covered by most PPO',
				'text'     => 'Unhurried first visits for children, and back-to-back appointments for the whole family.',
				'more'     => array( 'Sealants and fluoride', 'Parents welcome in the room', 'Saturday appointments for school-age kids' ),
			),
			array(
				'title'    => 'Emergencies',
				'type'     => 'Same day',
				'duration' => 'Call first',
				'from'     => 'Exam from $89',
				'text'     => 'Severe pain, a broken or knocked-out tooth, or swelling. Call and we hold a same-day slot.',
				'more'     => array( 'Same-day slots kept free every morning', 'Pain relief first, plan second', 'Out of hours? The voicemail has an on-call number' ),
			),
		),

		// 03 — Practice numbers (sample figures).
		'stats'           => array(
			array(
				'value'  => 18,
				'suffix' => '',
				'label'  => 'years in practice',
			),
			array(
				'value'  => 12000,
				'suffix' => '+',
				'label'  => 'patients seen',
			),
			array(
				'value'    => 4.9,
				'suffix'   => '',
				'label'    => 'average review score',
				'decimals' => 1,
			),
			array(
				'value'  => 98,
				'suffix' => '%',
				'label'  => 'would recommend us',
			),
		),

		// 04 — Promises.
		'promises'        => array(
			array(
				'title' => 'The price comes before the treatment.',
				'text'  => 'Every recommendation arrives as a written plan with costs after insurance. You decide later, at home, if you like.',
			),
			array(
				'title' => 'You can stop at any moment.',
				'text'  => 'Raise a hand and we pause, no questions asked. It is the first thing we agree in the chair.',
			),
			array(
				'title' => 'Nothing is sold in the chair.',
				'text'  => 'No upselling with your mouth open. Options are discussed sitting up, face to face.',
			),
			array(
				'title' => 'Same week for new patients.',
				'text'  => 'And same day for pain. We keep slots free every morning for exactly that.',
			),
			array(
				'title' => 'The same dentist, every time.',
				'text'  => 'You won’t be passed around. The person who knows your mouth is the one treating it.',
			),
			array(
				'title' => 'Your time counts too.',
				'text'  => 'If we’re running more than 15 minutes late, we text you before you leave home.',
			),
		),

		// 05 — Case notes (illustrative, not real patients).
		'cases'           => array(
			array(
				'title'   => 'Whitening & polish',
				'who'     => 'Adult, coffee drinker',
				'visits'  => '1 visit · 75 min',
				'from'    => 'A3.5',
				'to'      => 'B1',
				'before'  => '#D8C08A',
				'after'   => '#F6F1E4',
				'crooked' => false,
				'chipped' => false,
				'note'    => 'Shade lifted five steps in one appointment, with trays for touch-ups.',
			),
			array(
				'title'   => 'Two porcelain veneers',
				'who'     => 'Adult, chipped front teeth',
				'visits'  => '2 visits · 3 weeks',
				'from'    => 'A3',
				'to'      => 'A1',
				'before'  => '#DCC797',
				'after'   => '#F3EDDD',
				'crooked' => false,
				'chipped' => true,
				'note'    => 'Edges rebuilt and colour matched to the neighbouring teeth.',
			),
			array(
				'title'   => 'Clear aligners',
				'who'     => 'Teen, crowding',
				'visits'  => '9 months · 6 check-ins',
				'from'    => 'A2',
				'to'      => 'A2',
				'before'  => '#E7DAB8',
				'after'   => '#EFE6CF',
				'crooked' => true,
				'chipped' => false,
				'note'    => 'Crowded front teeth aligned without brackets or wires.',
			),
		),

		// 06 — Voices (sample reviews written for this concept).
		'testimonials'    => array(
			array(
				'quote' => 'I hadn’t been to a dentist in six years. Nobody rushed me, and I left with a plan, a price and, honestly, a bit of relief.',
				'name'  => 'Jordan M.',
				'role'  => 'New patient · Checkup',
			),
			array(
				'quote' => 'They told me the cost of everything before I lay back in the chair. I’ve never had that happen anywhere.',
				'name'  => 'Priya S.',
				'role'  => 'Crown',
			),
			array(
				'quote' => 'Three kids, back to back, on a Saturday. The youngest asked when he could come back. That has never happened.',
				'name'  => 'Marcus T.',
				'role'  => 'Family patient',
			),
			array(
				'quote' => 'Cracked a tooth at ten, was in the chair by noon. Calm the whole way through, even though I wasn’t.',
				'name'  => 'Elena R.',
				'role'  => 'Emergency visit',
			),
		),

		// 07 — Prices (sample).
		'price_list'      => array(
			array( 'New patient visit', 'exam, 3D scan, X-rays, clean', '$99' ),
			array( 'Checkup & cleaning', 'without insurance', '$180' ),
			array( 'Tooth-coloured filling', 'per tooth', 'from $240' ),
			array( 'Porcelain crown', 'designed from your scan', 'from $1,300' ),
			array( 'Whitening', 'in chair, with take-home trays', '$399' ),
			array( 'Clear aligners', 'full treatment', 'from $4,800' ),
			array( 'Single implant', 'implant, abutment and crown', 'from $3,900' ),
		),
		'plan'            => array(
			'name'     => 'The Smile Plan',
			'price'    => '$32',
			'per'      => 'a month',
			'text'     => 'For patients without insurance.',
			'features' => array( 'Two checkups & cleanings a year', 'X-rays and 3D scans included', '20% off all other treatment', 'One emergency exam a year' ),
		),
		'calc_treatments' => array(
			'cleaning' => array(
				'label'    => 'Checkup & cleaning',
				'price'    => 180,
				'coverage' => 1.0,
			),
			'filling'  => array(
				'label'    => 'Tooth-coloured filling',
				'price'    => 240,
				'coverage' => 0.8,
			),
			'crown'    => array(
				'label'    => 'Porcelain crown',
				'price'    => 1300,
				'coverage' => 0.5,
			),
			'whiten'   => array(
				'label'    => 'Whitening',
				'price'    => 399,
				'coverage' => 0,
			),
			'aligners' => array(
				'label'    => 'Clear aligners',
				'price'    => 4800,
				'coverage' => 0.35,
			),
			'implant'  => array(
				'label'    => 'Single implant',
				'price'    => 3900,
				'coverage' => 0.25,
			),
		),

		// 08 — Questions.
		'faqs'            => array(
			array(
				'q' => 'Are you taking new patients?',
				'a' => 'Yes. Most new patients are seen within a week. Send a request below or call, and we’ll offer you two or three times.',
			),
			array(
				'q' => 'Which insurance do you take?',
				'a' => 'Most major PPO plans. We file the claim for you and check your benefits before the visit, so the estimate you get is the real one.',
			),
			array(
				'q' => 'What if I don’t have insurance?',
				'a' => 'The Smile Plan covers your checkups and takes 20% off everything else. For larger treatment there is monthly financing through a third-party lender.',
			),
			array(
				'q' => 'I’m genuinely scared of the dentist.',
				'a' => 'Then you’re who we built this practice for. Tell us when you book. We’ll schedule a longer first visit, explain each step before it happens, and you can stop at any time.',
			),
			array(
				'q' => 'Do you see emergencies?',
				'a' => 'Yes. Call first: we keep same-day slots every morning for pain, swelling and broken or knocked-out teeth.',
			),
			array(
				'q' => 'Is there parking?',
				'a' => 'The garage under the building validates for two hours. There is also a bike rack by the entrance, and the 1 and 801 buses stop outside.',
			),
		),

		// 09 — Comfort preferences offered in the booking form.
		// Preferred times, shared by the hero's quick start and the request form.
		'times'           => array( 'Weekday morning', 'Weekday afternoon', 'Saturday', 'Any time' ),

		'comforts'        => array( 'Noise-cancelling headphones', 'A weighted blanket', 'Explain every step first', 'Nitrous oxide (laughing gas)', 'Numbing gel before injections', 'Short breaks' ),
	);

	return isset( $data[ $key ] ) ? $data[ $key ] : null;
}

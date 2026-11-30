<?php
/**
 * U-Teal · Nadja's first 3 blog articles, EN + DE (ONE-TIME snippet)
 * Paste into wp-admin › Snippets › Add New · type PHP · "Only run once" · Save, then click ▶ (run).
 * Needs: Polylang with English (en) + Deutsch (de), Yoast SEO, Elementor Pro.
 * Safe to run twice: skips posts/pages/templates that already exist. Delete the snippet afterwards.
 *
 * 1. Post addresses become /blog/<slug>/ (German: /de/blog/<slug>/), as in Nadja's docs.
 * 2. German category "Einblicke" = translation of "Insights" (id 1).
 * 3. Creates the 3 articles in English and German (text, teaser = excerpt, date, picture,
 *    category, Yoast title + meta description) and links each pair as translations.
 * 4. Sets our 4 old sample posts (256–259) back to draft.
 * 5. German blog overview page "Neuigkeiten & Einblicke" (/de/beitraege/) = copy of /blog/ (274).
 * 6. German copy of the theme template "Blog post – single" (271).
 * Source: Nadja's docs 20261130_making_change_tangible_openEU_workshop,
 * 20261106_evaluation_european_universities_alliances, 20261130_are_universities_organisations.
 * Small typo fixes are listed in memory.md (1 Dec 2026).
 */

if ( ! function_exists( 'ut_b_h2' ) ) {
	function ut_b_h2( $t ) {
		return '<!-- wp:heading --><h2 class="wp-block-heading">' . $t . '</h2><!-- /wp:heading -->' . "\n\n";
	}
	function ut_b_h3( $t ) {
		return '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . $t . '</h3><!-- /wp:heading -->' . "\n\n";
	}
	function ut_b_p( $t ) {
		return '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->' . "\n\n";
	}
	function ut_b_list( $items ) {
		$out = '<!-- wp:list --><ul class="wp-block-list">';
		foreach ( $items as $item ) {
			$out .= '<!-- wp:list-item --><li>' . $item . '</li><!-- /wp:list-item -->';
		}
		return $out . '</ul><!-- /wp:list -->' . "\n\n";
	}
	function ut_b_button( $text, $href ) {
		return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . $href . '">' . $text . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->' . "\n\n";
	}
}

$ut_blog_posts = array(

	// ---------------------------------------------------------------- 1 · OpenEU workshop (15.11.2026)
	array(
		'date'  => '2026-11-15 09:00:00',
		'image' => 636,
		'en'    => array(
			'slug'    => 'workshop-change-in-universities',
			'title'   => 'Making change in universities tangible: a workshop at the OpenEU Festival',
			'seo'     => 'Making change in universities tangible | U-teal',
			'meta'    => 'How does meaningful change happen in universities? A workshop combining Lewis Deep Democracy and Theory U, and a format universities can book for their teams.',
			'excerpt' => 'At the start, participants described change in universities as “challenging” and “slow moving”. Sixty minutes later with: “possibility” and “hope”. How we worked on change in universities at the OpenEU Festival.',
			'content' =>
				ut_b_p( 'At the OpenEU Festival in October 2026, a colleague and I hosted a workshop on a simple but central question: how does meaningful change actually happen inside universities, and what helps or hinders it in everyday practice?' ) .
				ut_b_p( 'The festival is designed and run by students of the OpenEU European Universities alliance, and they describe its idea plainly: “No hour-long lectures, no muted microphones.” That suited us well. We did not want to talk about change. We wanted participants to experience it.' ) .
				ut_b_h2( 'Before and after' ) .
				ut_b_p( 'At the start of the workshop, we asked participants for one word that comes to mind when they think about change in universities. They wrote: challenging, slow moving, too many changes. And also: trust, beginning, responsibility.' ) .
				ut_b_p( 'Sixty minutes later, we asked the same question. The answers: inspiration, possibility, hope, joyfulness.' ) .
				ut_b_h2( 'How we worked' ) .
				ut_b_p( 'We brought together Lewis Deep Democracy and Theory U, so that change could be explored at the level of lived experience rather than abstract analysis. The workshop had four steps.' ) .
				ut_b_h3( '1. Giving a change situation a shape' ) .
				ut_b_p( 'Participants connected to a personal change situation and embodied it in a physical shape, using an exercise from <a href="/methods/#social-presencing-theater">Social Presencing Theater</a>. The method uses simple movement to make visible what is hard to put into words, and to notice how a situation wants to shift.' ) .
				ut_b_h3( '2. Looking below the waterline' ) .
				ut_b_p( 'With the Iceberg model, participants looked beneath the visible events that shape change: recurring patterns, structures and the assumptions behind them. In universities, much of what slows change sits below the waterline.' ) .
				ut_b_h3( '3. Mapping resistance' ) .
				ut_b_p( 'Lewis Deep Democracy treats resistance as information, not as an obstacle to overcome. Along its resistance line, participants explored where resistance to their change might show up, from small signs such as jokes or silence to open conflict.' ) .
				ut_b_h3( '4. Finding a first step' ) .
				ut_b_p( 'We closed with journaling on two questions: What might I need to let go of? What could be my first step?' ) .
				ut_b_h2( 'What participants experienced' ) .
				ut_b_p( 'In the embodiment exercise, some described their shift as moving from “not breathing” to “fresh flow”, or from “being a rock, not in touch with my feelings” to “flexible and fair towards myself”.' ) .
				ut_b_p( 'One hour does not transform an institution. But it did show us how quickly perspectives on change can open up when people get a safe space to feel, name and question what is going on.' ) .
				ut_b_h2( 'Bringing the workshop to your university' ) .
				ut_b_p( 'My colleague and I offer this workshop as a longer and more in-depth format for universities, adapted to your context: from half a day to longer formats, depending on what your university needs, on site or online. It works for leadership, project and alliance teams who are in the middle of a change process, or about to start one, and want to understand what moves it and what holds it back.' ) .
				ut_b_p( 'If you are leading change in your institution and would like to explore this with your team, we would be glad to hear from you.' ) .
				ut_b_button( 'Book a conversation', '/contact/' ),
		),
		'de'    => array(
			'slug'    => 'workshop-wandel-hochschulen',
			'title'   => 'Wandel an Hochschulen erlebbar machen: ein Workshop beim OpenEU Festival',
			'seo'     => 'Wandel an Hochschulen erlebbar machen | U-teal',
			'meta'    => 'Wie gelingt Wandel an Hochschulen? Ein Workshop mit Lewis Deep Democracy und Theory U, den Hochschulen für ihre Teams buchen können.',
			'excerpt' => 'Zu Beginn beschrieben die Teilnehmenden Wandel an Hochschulen als „herausfordernd“ und „langsam“. Sechzig Minuten später: „Möglichkeit“ und „Hoffnung“. So haben wir beim OpenEU Festival gearbeitet.',
			'content' =>
				ut_b_p( 'Beim OpenEU Festival im Oktober 2026 haben eine Kollegin und ich einen Workshop zu einer einfachen, aber zentralen Frage gestaltet: Wie gelingt Wandel an Hochschulen, und was unterstützt oder verhindert Wandel im Alltag?' ) .
				ut_b_p( 'Das Festival wurde von Studierenden der Europäischen Hochschulallianz OpenEU konzipiert und organisiert, mit folgender Idee: „Keine stundenlangen Vorträge, keine stummgeschalteten Mikrofone.“ Das passte gut zu uns. Wir wollten nicht über Wandel sprechen. Wir wollten, dass die Teilnehmenden ihn erleben.' ) .
				ut_b_h2( 'Vorher und nachher' ) .
				ut_b_p( 'Zu Beginn des Workshops baten wir die Teilnehmenden um ein Wort, das ihnen beim Gedanken an Wandel an Hochschulen einfällt. Sie schrieben: herausfordernd, langsam, zu viele Veränderungen. Und auch: Vertrauen, Anfang, Verantwortung.' ) .
				ut_b_p( 'Sechzig Minuten später stellten wir dieselbe Frage. Die Antworten: Inspiration, Möglichkeit, Hoffnung, Freude.' ) .
				ut_b_h2( 'Wie wir gearbeitet haben' ) .
				ut_b_p( 'Wir haben Lewis Deep Democracy und Theory U miteinander verbunden, damit sich Wandel auf der Ebene gelebter Erfahrung erkunden lässt statt in abstrakter Analyse. Der Workshop hatte vier Teile.' ) .
				ut_b_h3( '1. Einer Veränderungssituation eine Form geben' ) .
				ut_b_p( 'Die Teilnehmenden verbanden sich mit einer persönlichen Veränderungssituation und brachten sie mit einer Übung aus dem <a href="/de/methoden/#social-presencing-theater">Social Presencing Theater</a> in eine körperliche Form. Die Methode nutzt einfache Bewegung, um sichtbar zu machen, was sich schwer in Worte fassen lässt, und um wahrzunehmen, wohin sich eine Situation verändern will.' ) .
				ut_b_h3( '2. Unter die Wasseroberfläche schauen' ) .
				ut_b_p( 'Mit dem Eisbergmodell schauten die Teilnehmenden unter die sichtbaren Ereignisse, die Wandel prägen: wiederkehrende Muster, Strukturen und die Annahmen dahinter. An Hochschulen liegt vieles, was Wandel bremst, unter der Wasseroberfläche.' ) .
				ut_b_h3( '3. Widerstand sichtbar machen' ) .
				ut_b_p( 'Lewis Deep Democracy versteht Widerstand als Information und nicht als Hindernis, das es zu überwinden gilt. Entlang der Widerstandslinie erkundeten die Teilnehmenden, wo sich Widerstand gegen ihre Veränderung zeigen könnte, von kleinen Zeichen wie Witzen oder Schweigen bis zum offenen Konflikt.' ) .
				ut_b_h3( '4. Einen ersten Schritt finden' ) .
				ut_b_p( 'Zum Abschluss reflektierten die Teilnehmenden zu zwei Fragen in einer Journaling-Übung: Was muss ich vielleicht loslassen? Was könnte mein erster Schritt sein?' ) .
				ut_b_h2( 'Was die Teilnehmenden erlebt haben' ) .
				ut_b_p( 'In der Embodiment-Übung beschrieben einige ihre Veränderung als Bewegung von „nicht atmen“ zu „frischem Fluss“ oder von „ein Fels sein, ohne Kontakt zu meinen Gefühlen“ zu „beweglich und fair mir selbst gegenüber“.' ) .
				ut_b_p( 'Eine Stunde verändert keine Institution. Aber sie hat uns gezeigt, wie schnell sich der Blick auf Wandel öffnen kann, wenn Menschen einen geschützten Raum bekommen, um zu spüren, zu benennen und zu hinterfragen, was gerade geschieht.' ) .
				ut_b_h2( 'Den Workshop an Ihre Hochschule holen' ) .
				ut_b_p( 'Meine Kollegin und ich bieten diesen Workshop als längeres, vertiefendes Format für Hochschulen an, zugeschnitten auf Ihren Kontext: ab einem halben Tag, gern auch länger, je nachdem, was Ihre Hochschule braucht, vor Ort oder online. Er eignet sich für Leitungs-, Projekt- und Allianzteams, die mitten in einem Veränderungsprozess stehen oder einen beginnen und verstehen wollen, was ihn voranbringt und was ihn bremst.' ) .
				ut_b_p( 'Wenn Sie an Ihrer Hochschule Wandel gestalten und das mit Ihrem Team erkunden möchten, freuen wir uns, von Ihnen zu hören.' ) .
				ut_b_button( 'Gespräch vereinbaren', '/de/kontakt/' ),
		),
	),

	// ---------------------------------------------------------------- 2 · Evaluating alliances (30.10.2026)
	array(
		'date'  => '2026-10-30 09:00:00',
		'image' => 634,
		'en'    => array(
			'slug'    => 'evaluating-european-university-alliances',
			'title'   => 'How we evaluate European Universities alliances will shape their future',
			'seo'     => 'Evaluating European Universities alliances: five elements | U-teal',
			'meta'    => 'How should European Universities alliances evaluate impact? Five elements for an evaluation that ensures accountability and helps alliances learn.',
			'excerpt' => 'Indicators decide where attention and money go. Five elements an impact evaluation of European Universities alliances needs to ensure accountability without narrowing what alliances can become.',
			'content' =>
				ut_b_p( 'In complex systems, evaluation is never neutral. Indicators decide where attention and money go. And with that, they shape the direction an alliance takes.' ) .
				ut_b_p( 'After seven years and €1.1 billion in funding, alliances, ministries and researchers are looking for ways to evaluate impact that ensure accountability without narrowing what alliances can become. From a systemic perspective, I see five elements that an impact evaluation of European Universities alliances needs in order to respond to the challenges raised at the 2nd Research and Practice Symposium of the European Universities Initiative in Vienna.' ) .
				ut_b_h2( 'Five elements of an impact evaluation for alliances' ) .
				ut_b_h3( '1. It is participatory' ) .
				ut_b_p( 'Indicators imposed from the outside can lead to proxy substitution and attention capture. People start to work towards the indicator rather than towards what the indicator was meant to show. When, by contrast, students, staff and regional partners take part in defining what counts, the alliance becomes accountable to the people it serves, not only to its funder.' ) .
				ut_b_h3( '2. It runs alongside the work' ) .
				ut_b_p( 'The policy goals of the European Universities Initiative are deliberately open, and many alliances built their governance and launched their first activities before defining their vision. A developmental evaluation that accompanies the alliance and feeds what it learns back into decisions fits that reality better than a judgement at the end of a funding period.' ) .
				ut_b_h3( '3. It works with shared principles' ) .
				ut_b_p( 'Alliances differ widely in size, mission and governance. For evaluation, this creates a tension between uniform standards and “anything goes”. A few guiding principles, agreed across the European Universities Initiative, provide a shared basis for accountability and still leave room for the different missions of different alliances.' ) .
				ut_b_h3( '4. It captures the story of change' ) .
				ut_b_p( 'European Universities alliances contribute to changes that don’t show up in spreadsheets: attitudes, a sense of European belonging, new professional roles. Narrative formats with many voices, such as Learning Histories, can make these changes visible. That includes the voices that disagree.' ) .
				ut_b_h3( '5. It complements the data' ) .
				ut_b_p( 'Open data from the European Higher Education Sector Observatory remains essential, and so do approaches such as contribution analysis. But they need participatory formats alongside them that show what the numbers mean.' ) .
				ut_b_h2( 'What connects the five elements' ) .
				ut_b_p( 'What connects all these elements is the people who carry the alliance. Faculty, students and administrative staff who help decide what counts also take ownership of the change. And that ownership is what alliances need to remain sustainable beyond current funding cycles.' ) .
				ut_b_p( 'So, how could the way we evaluate European Universities alliances become part of the transformation they want to contribute to?' ) .
				ut_b_h2( 'Questions for your alliance' ) .
				ut_b_list( array(
					'Who in your alliance decides today what counts as impact?',
					'Which changes do people in your alliance talk about that no report captures?',
					'What would change if your evaluation were designed first of all to help you learn?',
				) ) .
				ut_b_p( 'If your alliance wants to reflect on its impact in a way its own people can learn from, let’s talk. I facilitate impact reflection and participatory evaluation processes: <a href="/internationalisation/">Internationalisation and university alliances</a>.' ) .
				ut_b_button( 'Book a conversation', '/contact/' ) .
				ut_b_h3( 'Sources' ) .
				ut_b_list( array(
					'Nadia Manzoni, <a href="https://www.universityworldnews.com/post.php?story=20260930112802401">“What impact will the European Universities Alliances have?”</a>, University World News, 30 September 2026',
					'European Universities Initiative: <a href="https://www.wu.ac.at/en/lotus">2nd Research and Practice Symposium, WU Vienna</a>',
				) ) .
				ut_b_p( '<em>First published on LinkedIn on 22 October 2026.</em>' ),
		),
		'de'    => array(
			'slug'    => 'evaluation-europaeischer-hochschulallianzen',
			'title'   => 'Wie wir europäische Hochschulallianzen evaluieren, entscheidet über ihre Zukunft',
			'seo'     => 'Evaluation europäischer Hochschulallianzen: fünf Elemente | U-teal',
			'meta'    => 'Wie lässt sich die Wirkung europäischer Hochschulallianzen evaluieren? Fünf Elemente für eine Evaluation, die Rechenschaft ermöglicht und Lernen fördert.',
			'excerpt' => 'Indikatoren entscheiden, wohin Aufmerksamkeit und Geld fließen. Fünf Elemente, die eine Wirkungsevaluation von Hochschulallianzen braucht, um Rechenschaft zu ermöglichen, ohne die Allianzen einzuengen.',
			'content' =>
				ut_b_p( 'In komplexen Systemen ist Evaluation nie neutral. Indikatoren entscheiden, wohin Aufmerksamkeit und Geld fließen. Und damit prägen sie, was aus einer Allianz werden kann.' ) .
				ut_b_p( 'Nach sieben Jahren und 1,1 Milliarden Euro Förderung suchen Allianzen, Ministerien und Forschende nach Wegen, Wirkung so zu evaluieren, dass Rechenschaft möglich wird, ohne einzuengen, was Allianzen werden können. Aus systemischer Sicht sehe ich fünf Elemente, die eine Wirkungsevaluation europäischer Hochschulallianzen braucht, um auf die Herausforderungen zu antworten, die beim zweiten Research and Practice Symposium der European Universities Initiative in Wien benannt wurden.' ) .
				ut_b_h2( 'Fünf Elemente einer Wirkungsevaluation für Allianzen' ) .
				ut_b_h3( '1. Sie ist partizipativ' ) .
				ut_b_p( 'Von außen vorgegebene Indikatoren können an die Stelle des eigentlichen Ziels treten und die Aufmerksamkeit ganz auf sich ziehen. Menschen arbeiten dann auf den Indikator hin und nicht mehr auf das, was er zeigen sollte. Wenn hingegen Studierende, Mitarbeitende und regionale Partnerorganisationen mitbestimmen, was zählt, legt die Allianz auch gegenüber den Menschen Rechenschaft ab, für die sie arbeitet, und nicht nur gegenüber ihrem Geldgeber.' ) .
				ut_b_h3( '2. Sie begleitet die Arbeit' ) .
				ut_b_p( 'Die politischen Ziele der European Universities Initiative sind bewusst offen formuliert, und viele Allianzen haben ihre Governance aufgebaut und erste Aktivitäten durchgeführt, bevor sie ihre Vision geschärft hatten. Eine entwicklungsbegleitende Evaluation (<em>Developmental Evaluation</em>), die die Allianz begleitet und Erkenntnisse in Entscheidungen zurückspielt, passt besser zu dieser Wirklichkeit als ein Urteil am Ende einer Förderperiode.' ) .
				ut_b_h3( '3. Sie arbeitet mit gemeinsamen Prinzipien' ) .
				ut_b_p( 'Jede Allianz ist einzigartig und die Allianzen unterscheiden sich stark. Für die Evaluation entsteht daraus eine Spannung zwischen einheitlichen Standards und „anything goes“. Wenige Leitprinzipien, auf die sich die European Universities Initiative insgesamt verständigt, schaffen gemeinsame Rechenschaft und lassen dennoch Raum für die unterschiedlichen Profile der Allianzen.' ) .
				ut_b_h3( '4. Sie erzählt die Geschichte des Wandels' ) .
				ut_b_p( 'Europäische Hochschulallianzen tragen zu Veränderungen bei, die in keiner Tabelle auftauchen: Haltungen, ein Gefühl europäischer Zugehörigkeit, neue berufliche Rollen. Erzählende Formate mit vielen Stimmen, etwa Learning Histories, können diese Veränderungen sichtbar machen. Auch die Stimmen, die widersprechen.' ) .
				ut_b_h3( '5. Sie ergänzt die Daten' ) .
				ut_b_p( 'Offene Daten des European Higher Education Sector Observatory bleiben unverzichtbar, ebenso Ansätze wie die Beitragsanalyse (<em>Contribution Analysis</em>). Es braucht aber auch partizipative Formate, die zeigen, was hinter den Zahlen steht.' ) .
				ut_b_h2( 'Was die fünf Elemente verbindet' ) .
				ut_b_p( 'Allen fünf Elementen gemeinsam ist der Blick auf die Menschen, die die Allianz tragen. Wissenschaftler:innen, Studierende und Mitarbeitende in der Verwaltung, die mitentscheiden, was zählt, übernehmen auch Verantwortung für den Wandel. Und es ist genau diese Verantwortung, die für die Nachhaltigkeit der Allianzen über Förderzyklen hinaus entscheidend ist.' ) .
				ut_b_p( 'Wie kann also die Art, wie wir evaluieren, selbst Teil der Transformation werden, zu der europäische Hochschulallianzen beitragen wollen?' ) .
				ut_b_h2( 'Fragen für Ihre Allianz' ) .
				ut_b_list( array(
					'Wer entscheidet in Ihrer Allianz heute, was als Wirkung zählt?',
					'Von welchen Veränderungen erzählen Menschen in Ihrer Allianz, die in keinem Bericht vorkommen?',
					'Was würde sich ändern, wenn Ihre Evaluation vor allem dazu da wäre, dass Sie daraus lernen?',
				) ) .
				ut_b_p( 'Wenn Ihre Allianz ihre Wirkung so reflektieren möchte, dass die Menschen, die sie gestalten, daraus lernen, lassen Sie uns sprechen. Ich begleite Wirkungsreflexion und partizipative Evaluationsprozesse: <a href="/de/internationalisierung/">Internationalisierung und Hochschulallianzen</a>.' ) .
				ut_b_button( 'Gespräch vereinbaren', '/de/kontakt/' ) .
				ut_b_h3( 'Quellen' ) .
				ut_b_list( array(
					'Nadia Manzoni, <a href="https://www.universityworldnews.com/post.php?story=20260930112802401">„What impact will the European Universities Alliances have?“</a>, University World News, 30. September 2026',
					'European Universities Initiative: <a href="https://www.wu.ac.at/en/lotus">2nd Research and Practice Symposium, WU Wien</a>',
				) ) .
				ut_b_p( '<em>Erstmals veröffentlicht auf LinkedIn am 22. Oktober 2026.</em>' ),
		),
	),

	// ---------------------------------------------------------------- 3 · Are universities organisations? (15.10.2026)
	array(
		'date'  => '2026-10-15 09:00:00',
		'image' => 635,
		'en'    => array(
			'slug'    => 'are-universities-organisations',
			'title'   => 'Are universities organisations?',
			'seo'     => 'Are universities organisations? | U-teal',
			'meta'    => 'Universities have the formal markers of an organisation. Expert loyalty, emergent decisions and loose coupling set them apart. What that means for organisational development.',
			'excerpt' => 'On paper, yes. But expert loyalty, emergent decisions and loose coupling make universities a distinctive kind of organisation. What that means for organisational development.',
			'content' =>
				ut_b_p( 'On paper: yes. They have a clear purpose: research, teaching and engagement with society. They have formal hierarchies: faculties, departments, a rectorate. And they have defined membership: academic and administrative staff.' ) .
				ut_b_p( 'But anyone who has worked in or with a university knows that something else is going on beneath the surface. Strategies are written by brilliant experts in their fields, yet often with little shared understanding of how the institution actually works. Academics and administrators live in a persistent tension, each with their own logic. And decisions seem to come from nowhere, or from everywhere at once.' ) .
				ut_b_p( 'All this shows that universities are a particular kind of organisation.' ) .
				ut_b_h2( 'What makes universities different' ) .
				ut_b_h3( 'Expert organisations with weak central loyalty' ) .
				ut_b_p( 'Academics tend to identify more with their discipline than with their institution. Their reference point is the scientific community in their field, often spread across the world, more than their own university.' ) .
				ut_b_h3( 'Organised anarchy' ) .
				ut_b_p( 'Decisions take shape across senate, faculty boards, committees and many informal conversations, and are often more emergent than planned. Michael Cohen, James March and Johan Olsen called this organised anarchy.' ) .
				ut_b_h3( 'Loose coupling' ) .
				ut_b_p( 'The connections between leadership, departments and individual researchers are deliberately loose. Karl Weick described educational organisations as loosely coupled systems: parts that respond to each other, but keep their own identity and room to act.' ) .
				ut_b_h3( 'Two logics under one roof' ) .
				ut_b_p( 'Most people who have worked at a university know the tension and the cultural differences between academic and administrative staff. Leadership adds another layer: academics who have excelled in their field are often asked to lead faculties, departments or whole institutions without having learned much about how organisations work. That gap between disciplinary expertise and organisational understanding marks many universities.' ) .
				ut_b_h3( 'More than an organisation' ) .
				ut_b_p( 'Universities are also institutions, with values and identities that run deeper than any organisational chart. Change in a university touches what it means to be a scientist or a scholar.' ) .
				ut_b_h2( 'What this means for organisational development' ) .
				ut_b_p( 'Importing standard management or change concepts into universities without understanding these features is unlikely to work. A rollout plan designed at the top meets loose coupling. A decision taken by leadership meets committees that see things differently. Higher education needs organisational development that takes its distinctive logic seriously, not one that tries to fix what may not be broken.' ) .
				ut_b_p( 'In practice, that means:' ) .
				ut_b_list( array(
					'working with the disciplines rather than around them, and connecting change to what people care about in research and teaching',
					'taking committees seriously as the places where decisions really happen, and designing processes with them from the start',
					'creating spaces where academic and administrative staff can understand each other’s logic',
					'working step by step, with pilots and regular reflection, because in an organised anarchy the path cannot be fully planned in advance',
					'giving room to the questions of identity and values that change raises, instead of treating them as resistance',
				) ) .
				ut_b_h2( 'How I work with universities' ) .
				ut_b_p( 'I have worked in higher education since 2007 and know from the inside how universities decide and where friction arises. As a systemic organisational developer and coach, I accompany universities in change processes that start from their own logic and involve the people who carry them: <a href="/organisational-development/">Organisational development</a>.' ) .
				ut_b_button( 'Book a conversation', '/contact/' ) .
				ut_b_p( '<em>Based on two LinkedIn posts from July 2026.</em>' ),
		),
		'de'    => array(
			'slug'    => 'sind-hochschulen-organisationen',
			'title'   => 'Sind Hochschulen Organisationen?',
			'seo'     => 'Sind Hochschulen Organisationen? | U-teal',
			'meta'    => 'Hochschulen haben die Merkmale einer Organisation. Expertenloyalität, emergente Entscheidungen und lose Kopplung machen sie besonders. Was das für Organisationsentwicklung heißt.',
			'excerpt' => 'Auf dem Papier ja. Doch Expertenloyalität, emergente Entscheidungen und lose Kopplung machen Hochschulen zu besonderen Organisationen. Was das für Organisationsentwicklung bedeutet.',
			'content' =>
				ut_b_p( 'Auf dem Papier: ja. Sie haben einen klaren Zweck: Forschung, Lehre und gesellschaftliches Engagement. Sie haben formale Hierarchien: Fakultäten, Institute, eine Hochschulleitung. Und sie haben eine festgelegte Mitgliedschaft: wissenschaftliches und Verwaltungspersonal.' ) .
				ut_b_p( 'Wer schon einmal an oder mit einer Hochschule gearbeitet hat, weiß aber, dass unter der Oberfläche etwas anderes vor sich geht. Strategien werden von brillanten Expert:innen ihres Fachs geschrieben, oft aber mit wenig Verständnis davon, wie die Institution tatsächlich funktioniert. Wissenschaft und Verwaltung leben in einer dauerhaften Spannung, jede mit ihrer eigenen Logik. Und Entscheidungen scheinen aus dem Nichts zu kommen oder gleichzeitig von überall her.' ) .
				ut_b_p( 'All das zeigt: Hochschulen sind eine besondere Art von Organisation.' ) .
				ut_b_h2( 'Was Hochschulen besonders macht' ) .
				ut_b_h3( 'Expertenorganisationen' ) .
				ut_b_p( 'Wissenschaftler:innen identifizieren sich eher mit ihrer Disziplin als mit ihrer Institution. Ihr Bezugspunkt ist die Fachgemeinschaft, oft über die ganze Welt verteilt, mehr als die eigene Hochschule.' ) .
				ut_b_h3( 'Organisierte Anarchie' ) .
				ut_b_p( 'Entscheidungen entstehen im Senat, in Fakultätsräten, Kommissionen und vielen informellen Gesprächen, und oft eher emergent als geplant. Michael Cohen, James March und Johan Olsen nannten das organisierte Anarchie.' ) .
				ut_b_h3( 'Lose Kopplung' ) .
				ut_b_p( 'Die Verbindungen zwischen Leitung, Fakultäten und einzelnen Forschenden sind bewusst locker. Karl Weick beschrieb Bildungsorganisationen als lose gekoppelte Systeme: Teile, die aufeinander reagieren, aber ihre eigene Identität und ihren Handlungsspielraum behalten.' ) .
				ut_b_h3( 'Zwei Logiken unter einem Dach' ) .
				ut_b_p( 'Die meisten, die an einer Hochschule gearbeitet haben, kennen die Spannung und die kulturellen Unterschiede zwischen Wissenschaft und Verwaltung. Bei der Führung kommt eine weitere Ebene hinzu: Wissenschaftler:innen, die in ihrem Fach herausragen, sollen oft Fakultäten, Institute oder ganze Hochschulen leiten, ohne viel darüber gelernt zu haben, wie Organisationen funktionieren. Diese Lücke zwischen fachlicher Expertise und Organisationsverständnis prägt viele Hochschulen.' ) .
				ut_b_h3( 'Mehr als eine Organisation' ) .
				ut_b_p( 'Hochschulen sind auch Institutionen, mit Werten und Identitäten, die tiefer reichen als jedes Organigramm. Veränderung an einer Hochschule berührt, was es heißt, Wissenschaftler:in zu sein.' ) .
				ut_b_h2( 'Was das für Organisationsentwicklung bedeutet' ) .
				ut_b_p( 'Standardkonzepte aus Management und Veränderungsmanagement auf Hochschulen zu übertragen, ohne diese Merkmale zu verstehen, funktioniert kaum. Ein Umsetzungsplan, der an der Spitze entworfen wurde, trifft auf lose Kopplung. Eine Entscheidung der Hochschulleitung trifft auf Gremien, die die Dinge anders sehen. Hochschulen brauchen eine Organisationsentwicklung, die ihre eigene Logik ernst nimmt, und keine, die reparieren will, was vielleicht gar nicht kaputt ist.' ) .
				ut_b_p( 'In der Praxis heißt das:' ) .
				ut_b_list( array(
					'mit den Disziplinen arbeiten statt um sie herum und Veränderung mit dem verbinden, was Menschen in Forschung und Lehre wichtig ist',
					'Gremien als die Orte ernst nehmen, an denen Entscheidungen wirklich fallen, und Prozesse von Anfang an mit ihnen gestalten',
					'Räume schaffen, in denen Wissenschaft und Verwaltung die Logik der jeweils anderen Seite verstehen können',
					'Schritt für Schritt vorgehen, mit Pilotvorhaben und regelmäßiger Reflexion, weil sich in einer organisierten Anarchie der Weg nicht vollständig im Voraus planen lässt',
					'den Fragen nach Identität und Werten, die Veränderung aufwirft, Raum geben, statt sie als Widerstand zu behandeln',
				) ) .
				ut_b_h2( 'Wie ich mit Hochschulen arbeite' ) .
				ut_b_p( 'Ich arbeite seit 2007 im Hochschulsektor und weiß von innen, wie Hochschulen entscheiden und wo Reibung entsteht. Als systemische Organisationsentwicklerin und Coachin begleite ich Hochschulen in Veränderungsprozessen, die von ihrer eigenen Logik ausgehen und die Menschen einbeziehen, die diese Prozesse tragen: <a href="/de/organisationsentwicklung/">Organisationsentwicklung</a>.' ) .
				ut_b_button( 'Gespräch vereinbaren', '/de/kontakt/' ) .
				ut_b_p( '<em>Basiert auf zwei LinkedIn-Beiträgen vom Juli 2026.</em>' ),
		),
	),
);

$ut_blog_seed_run = function () use ( $ut_blog_posts ) {
	if ( ! function_exists( 'pll_set_post_language' ) ) {
		return;
	}

	// 1. Post addresses: /blog/<slug>/
	global $wp_rewrite;
	if ( '/blog/%postname%/' !== get_option( 'permalink_structure' ) ) {
		$wp_rewrite->set_permalink_structure( '/blog/%postname%/' );
	}

	// 2. German category = translation of "Insights" (id 1)
	$cat_en = 1;
	if ( function_exists( 'pll_get_term_language' ) && ! pll_get_term_language( $cat_en ) ) {
		pll_set_term_language( $cat_en, 'en' );
	}
	$cat_de = function_exists( 'pll_get_term' ) ? pll_get_term( $cat_en, 'de' ) : 0;
	if ( ! $cat_de ) {
		$existing = get_term_by( 'slug', 'einblicke', 'category' );
		if ( $existing ) {
			$cat_de = $existing->term_id;
		} else {
			$t = wp_insert_term( 'Einblicke', 'category', array( 'slug' => 'einblicke' ) );
			$cat_de = is_wp_error( $t ) ? 0 : $t['term_id'];
		}
		if ( $cat_de ) {
			pll_set_term_language( $cat_de, 'de' );
			pll_save_term_translations( array( 'en' => $cat_en, 'de' => $cat_de ) );
		}
	}

	// 3. Articles EN + DE
	$author = get_post_field( 'post_author', 259 ) ?: 1;
	foreach ( $ut_blog_posts as $a ) {
		$ids = array();
		foreach ( array( 'en', 'de' ) as $lang ) {
			$d = $a[ $lang ];
			$found = get_posts( array(
				'name'        => $d['slug'],
				'post_type'   => 'post',
				'post_status' => 'any',
				'numberposts' => 1,
				'lang'        => '',
				'fields'      => 'ids',
			) );
			if ( $found ) {
				$ids[ $lang ] = $found[0];
				continue;
			}
			$id = wp_insert_post( array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'post_title'     => $d['title'],
				'post_name'      => $d['slug'],
				'post_excerpt'   => $d['excerpt'],
				'post_content'   => $d['content'],
				'post_date'      => $a['date'],
				'post_date_gmt'  => get_gmt_from_date( $a['date'] ),
				'post_author'    => $author,
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			), true );
			if ( is_wp_error( $id ) ) {
				continue;
			}
			pll_set_post_language( $id, $lang );
			wp_set_post_categories( $id, array( 'en' === $lang ? $cat_en : $cat_de ) );
			set_post_thumbnail( $id, $a['image'] );
			update_post_meta( $id, '_yoast_wpseo_title', $d['seo'] );
			update_post_meta( $id, '_yoast_wpseo_metadesc', $d['meta'] );
			$ids[ $lang ] = $id;
		}
		if ( count( $ids ) === 2 ) {
			pll_save_post_translations( $ids );
		}
	}

	// 4. Our 4 old sample posts back to draft
	foreach ( array( 256, 257, 258, 259 ) as $old ) {
		if ( 'publish' === get_post_status( $old ) ) {
			wp_update_post( array( 'ID' => $old, 'post_status' => 'draft' ) );
		}
	}

	// 5 + 6. German copies: blog page 274 and template 271
	$copy_meta = array(
		'_elementor_data',
		'_elementor_edit_mode',
		'_elementor_template_type',
		'_elementor_version',
		'_elementor_pro_version',
		'_elementor_page_settings',
		'_elementor_conditions',
		'_wp_page_template',
	);
	$copies = array(
		274 => array( 'type' => 'page', 'title' => 'Neuigkeiten & Einblicke', 'slug' => 'beitraege' ),
		271 => array( 'type' => 'elementor_library', 'title' => 'Blog post – single – DE', 'slug' => '' ),
	);
	foreach ( $copies as $en_id => $c ) {
		$en = get_post( $en_id );
		if ( ! $en ) {
			continue;
		}
		$tr = pll_get_post_translations( $en_id );
		if ( ! empty( $tr['de'] ) ) {
			continue;
		}
		if ( empty( $tr['en'] ) ) {
			pll_set_post_language( $en_id, 'en' );
		}
		$args = array(
			'post_type'   => $c['type'],
			'post_status' => 'publish',
			'post_title'  => $c['title'],
			'post_author' => $en->post_author,
		);
		if ( $c['slug'] ) {
			$args['post_name'] = $c['slug'];
		}
		$de_id = wp_insert_post( $args, true );
		if ( is_wp_error( $de_id ) ) {
			continue;
		}
		foreach ( $copy_meta as $key ) {
			$val = get_post_meta( $en_id, $key, true );
			if ( '' === $val || null === $val ) {
				continue;
			}
			update_post_meta( $de_id, $key, is_string( $val ) ? wp_slash( $val ) : $val );
		}
		if ( 'elementor_library' === $c['type'] ) {
			$types = wp_get_object_terms( $en_id, 'elementor_library_type', array( 'fields' => 'slugs' ) );
			if ( ! is_wp_error( $types ) && $types ) {
				wp_set_object_terms( $de_id, $types, 'elementor_library_type' );
			}
		} else {
			update_post_meta( $de_id, '_yoast_wpseo_title', 'Neuigkeiten & Einblicke | U-teal' );
			update_post_meta( $de_id, '_yoast_wpseo_metadesc', 'Beiträge von Nadja Gmelch zu Internationalisierung, Strategie, Evaluation und Wandel an Hochschulen und in Hochschulallianzen.' );
		}
		pll_set_post_language( $de_id, 'de' );
		$tr['en'] = $en_id;
		$tr['de'] = $de_id;
		pll_save_post_translations( $tr );
	}

	// Refresh Elementor Pro's theme-builder conditions cache + rewrite rules
	if ( class_exists( '\ElementorPro\Plugin' ) ) {
		$tb = \ElementorPro\Plugin::instance()->modules_manager->get_modules( 'theme-builder' );
		if ( $tb && method_exists( $tb, 'get_conditions_manager' ) ) {
			$tb->get_conditions_manager()->get_cache()->regenerate();
		}
	}
	flush_rewrite_rules( false );
};

if ( did_action( 'wp_loaded' ) ) {
	$ut_blog_seed_run();
} else {
	add_action( 'wp_loaded', $ut_blog_seed_run, 99 );
}

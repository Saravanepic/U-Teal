<?php
/**
 * U-teal · Spanish case studies: groups, tile text, intro/heading fields, quotes, service links, clean-up
 *
 * Where: wp-admin › Snippets › Add New
 *   Title: "ES case studies fix (run once)"
 *   Type: PHP · Run snippet everywhere · Activate
 *   (Paste everything BELOW the opening "<?php" line.)
 *
 * What (only the 7 Spanish case studies 792, 858, 860, 870, 874, 876, 878; nothing else):
 *   1. Case group: Higher education / Other sectors (same as the English ones) -> they appear on /es/referencias/
 *   2. Excerpt = tile text for the overview (Spanish translation of the English tile text)
 *   3. Fields cs_intro / cs_approach_heading: taken from the first paragraph and the first H2 of Nadja's
 *      text (they were English copies). The paragraph and the H2 are removed from the body so they
 *      are not shown twice (same structure as the English and German cases).
 *   4. Quote fields (Bifröst, FAS: Spanish translation of the English quotes) and service button link
 *      (Spanish service page, same mapping as English)
 *   5. Body clean-up: <dfn> italic wrappers removed, empty quote/paragraph blocks removed, her trailing
 *      "Más sobre este servicio" line removed (the button does that), bold removed inside headings.
 *   6. Bifröst only: the "(link …)" notes become real links, the three steps become a numbered list
 *      with bold labels (like the English page).
 * Runs once on the next wp-admin page load (flag option). Each save keeps a revision. Delete afterwards.
 */
add_action( 'admin_init', function () {
	if ( get_option( 'uteal_es_cases_fix_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$he = 8; // Higher education
	$os = 9; // Other sectors
	$cases = array(
		792 => array(
			'group'   => $he,
			'service' => '/es/internacionalizacion-universitaria/',
			'excerpt' => 'La Universidad de Bifröst, en Islandia, había pasado a la enseñanza totalmente online, pero su estrategia de internacionalización seguía siendo anterior a ese cambio. Acompañé al equipo de dirección y a la oficina internacional en el desarrollo de nuevos modelos de intercambio para el aprendizaje digital y en la reorientación de sus colaboraciones internacionales. Desde entonces, la universidad ha puesto ambos en práctica.',
			'quote'   => array( 'Nadja combina un profundo conocimiento de la educación superior internacional con un proceso claro y participativo. Escuchó con atención a nuestro equipo, hizo visible nuestra situación y nos ayudó a encontrar una dirección que todos pudiéramos respaldar.', 'Margrét Jónsdóttir', 'Exrectora, Universidad de Bifröst, Islandia' ),
		),
		858 => array(
			'group'   => $he,
			'service' => '/es/consultoria-estrategica/',
			'excerpt' => 'La Fundació Autònoma Solidària es la fundación de la Universitat Autònoma de Barcelona para el compromiso social y la cooperación al desarrollo. Como responsable del proyecto, evalué junto con una colega una de las colaboraciones universitarias de largo recorrido de la fundación. Analizamos qué había logrado, hasta qué punto su impacto había sido duradero y qué se podía trasladar a otras colaboraciones. Desde entonces, la fundación ha utilizado nuestras recomendaciones para reorientar su enfoque de la cooperación internacional.',
			'quote'   => array( 'La evaluación de Nadja nos dio una imagen clara de lo que logran nuestras actividades y de dónde debemos centrarnos. Con esta base pudimos reorientar la dirección futura del trabajo de cooperación al desarrollo de la Fundación.', 'Jordi Prat', 'Director, Fundació Autònoma Solidària, Universitat Autònoma de Barcelona, España' ),
		),
		860 => array(
			'group'   => $he,
			'service' => '/es/consultoria-estrategica/',
			'excerpt' => 'Desde 1994, PROBRAL financia proyectos de investigación conjuntos entre grupos de investigación alemanes y brasileños, así como la movilidad del personal investigador en inicio de carrera. Con motivo del 20.º aniversario del programa, formé parte, como asociada, del equipo de evaluación de joyn-coop para el DAAD. Desde entonces, el DAAD y la CAPES de Brasil han aplicado nuestras recomendaciones para el futuro del programa.',
		),
		874 => array(
			'group'   => $he,
			'service' => '/es/consultoria-estrategica/',
			'excerpt' => 'ERAfrica fue una red de organismos de financiación europeos y africanos, financiada por la UE, que quería construir una cooperación duradera en investigación en ciencia y tecnología. Formé parte, como asociada, del equipo de evaluación de joyn-coop para una de las convocatorias conjuntas de la red. Analizamos dónde habían surgido dificultades en la planificación, la ejecución y la financiación, y desarrollamos recomendaciones que sentaron las bases para las siguientes convocatorias conjuntas del consorcio.',
		),
		870 => array(
			'group'   => $he,
			'service' => '/es/internacionalizacion-universitaria/',
			'excerpt' => 'NORPART financia la cooperación académica a largo plazo y la movilidad recíproca de estudiantes entre universidades noruegas e instituciones socias del Sur Global. Como miembro del panel externo de personas expertas, evalué solicitudes de financiación de colaboraciones universitarias. Nuestras valoraciones sirvieron de base para las decisiones de financiación.',
		),
		876 => array(
			'group'   => $os,
			'service' => '/es/desarrollo-organizacional/',
			'excerpt' => 'La Plataforma alemana para la Reconstrucción de Ucrania, una iniciativa del Gobierno federal alemán, reúne a empresas, municipios, sociedad civil y ciencia para reforzar la contribución de Alemania a la reconstrucción de Ucrania. Como consultora sénior de joyn-coop, apoyé a la secretaría de la plataforma durante más de un año en desarrollo organizacional y facilitación de procesos, por encargo de la GIZ y del BMZ. Esto incluyó formas de trabajo ágiles para el equipo distribuido, eventos de red participativos, talleres de prototipado y coaching. Desde entonces, la plataforma ha introducido nuevos formatos y nuevas formas de colaborar.',
		),
		878 => array(
			'group'   => $os,
			'service' => '/es/liderazgo-y-coaching/',
			'excerpt' => 'Una fundación europea del clima con equipos en varios países se propuso prepararse para los próximos años en un proceso «Fit for Future». Como consultora sénior de joyn-coop, apoyé el proceso de desarrollo organizacional, en el que la fundación renovó junto con su personal su visión y sus valores, su cultura, sus procesos y sus decisiones. También desarrollé un programa de liderazgo para que las personas con cargos directivos pusieran en práctica la nueva misión. Una gran mayoría del personal de la fundación participó activamente en el proceso.',
		),
	);

	foreach ( $cases as $id => $d ) {
		$post = get_post( $id );
		if ( ! $post || 'case_study' !== $post->post_type ) {
			continue;
		}
		$c = $post->post_content;

		// 5. clean-up
		$c = preg_replace( '#</?dfn>#', '', $c );
		$c = preg_replace( '#<!-- wp:quote -->\s*<blockquote class="wp-block-quote">\s*</blockquote>\s*<!-- /wp:quote -->\s*#', '', $c );

		// 3. intro (first paragraph) and approach heading (first H2)
		$intro   = '';
		$heading = '';
		if ( preg_match( '#^\s*<!-- wp:paragraph -->\s*<p>(.*?)</p>\s*<!-- /wp:paragraph -->\s*#s', $c, $m ) ) {
			$intro = trim( preg_replace( '#^(<br\s*/?>\s*)+#', '', $m[1] ) );
			$c     = substr( $c, strlen( $m[0] ) );
		}
		if ( preg_match( '#^\s*<!-- wp:heading -->\s*<h2[^>]*>(.*?)</h2>\s*<!-- /wp:heading -->\s*#s', $c, $m ) ) {
			$heading = trim( wp_strip_all_tags( $m[1] ) );
			$c       = substr( $c, strlen( $m[0] ) );
		}
		$c = preg_replace( '#<!-- wp:paragraph -->\s*<p>\s*</p>\s*<!-- /wp:paragraph -->\s*#', '', $c );
		$c = preg_replace( '#<!-- wp:paragraph -->\s*<p><a href="[^"]*">Más sobre este servicio</a></p>\s*<!-- /wp:paragraph -->\s*#', '', $c );
		$c = preg_replace_callback( '#(<h[23][^>]*>)(.*?)(</h[23]>)#s', function ( $m ) {
			return $m[1] . wp_strip_all_tags( $m[2] ) . $m[3];
		}, $c );

		// 6. Bifröst only
		if ( 792 === $id ) {
			$c = str_replace(
				array(
					'los tres pasos con los que diseño los procesos de cambio (link /es/#como-trabajo)',
					'design thinking (link: /es/metodos#design-thinking)',
					'3D mapping (link: /es/metodos#3d-mapping)',
					'<li>Observar:',
					'<li>Orientar:',
					'<li>Actuar con impacto:',
				),
				array(
					'<a href="/es/#como-trabajo">los tres pasos con los que diseño los procesos de cambio</a>',
					'<a href="/es/metodos/#design-thinking">design thinking</a>',
					'<a href="/es/metodos/#3d-mapping">3D mapping</a>',
					'<li><strong>Observar</strong>:',
					'<li><strong>Orientar</strong>:',
					'<li><strong>Actuar con impacto</strong>:',
				),
				$c
			);
			$c = preg_replace_callback( '#<!-- wp:list -->\s*<ul class="wp-block-list">((?:(?!</ul>).)*?<strong>Observar</strong>.*?)</ul>\s*<!-- /wp:list -->#s', function ( $m ) {
				return '<!-- wp:list {"ordered":true,"className":"ut-steps-list"} --><ol class="wp-block-list ut-steps-list">' . $m[1] . '</ol><!-- /wp:list -->';
			}, $c );
		}

		wp_update_post( wp_slash( array(
			'ID'           => $id,
			'post_content' => trim( $c ),
			'post_excerpt' => $d['excerpt'],
		) ) );

		// 1. group
		wp_set_object_terms( $id, array( (int) $d['group'] ), 'case_group', false );

		// 3./4. fields
		if ( $intro ) {
			update_post_meta( $id, 'cs_intro', wp_slash( $intro ) );
		}
		if ( $heading ) {
			update_post_meta( $id, 'cs_approach_heading', wp_slash( $heading ) );
		}
		update_post_meta( $id, 'cs_service_link', $d['service'] );
		$q = isset( $d['quote'] ) ? $d['quote'] : array( '', '', '' );
		update_post_meta( $id, 'cs_quote', wp_slash( $q[0] ) );
		update_post_meta( $id, 'cs_quote_name', wp_slash( $q[1] ) );
		update_post_meta( $id, 'cs_quote_role', wp_slash( $q[2] ) );
	}
	update_option( 'uteal_es_cases_fix_done', 1, false );
} );

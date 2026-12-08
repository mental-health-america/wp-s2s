<?php
/**
 * Thought Activity Container
 */

get_header();

?>

<div class="wrap narrow">

	<?php
		// General Vars
		// This page is identical for every visitor so it can be page-cached. Anything specific to
		// the visitor (unfinished draft, answers, current step, nonces, started time) is loaded by
		// getThoughtActivityState and applied in mha_activity.js.
		$activity_id = get_the_ID();
	?>

	<div id="thought-history" class="bubble thin light-blue round-bl">
		<div class="inner" style="display: none;"></div>
	</div>
	<div id="start-over-container" style="display: none;">
		<p class="text-right ">
			<button id="start-over" class="plain" data-nonce="">Start New Thought &raquo;</button>
		</p>
	</div>

	<form action="<?php the_permalink(); ?>" method="POST" autocomplete="off" id="form-activity">
		
		<?php 
			/**
			 * Introduction (hidden by JS when returning with an unfinished thought)
			 */
			while ( have_posts() ) : the_post();
				get_template_part( 'templates/blocks/content', 'plain' );
			endwhile;
		?>

		<div class="activity-response bubble light-blue round-bl mb-4">
		<div class="inner">

			<div class="question-item form-item initial">
				<label><?php the_field('question'); ?></label>
				<p class="text-entry">
					<textarea name="thought_0" data-question="0" class="required" required placeholder="Your answer"></textarea>
					<div class="validation"></div>
				</p>
				<div class="text-actions">
					<button class="submit bar submit-initial-thought self-thought" value="0">Submit &raquo;</button>
				</div>
			</div>

			<div class="form-actions">	
				<?php
					$source = '';
					if (get_query_var('source')) {
						$source = get_query_var('source');
					}
				?>	
				<input type="hidden" name="nonce" value="" />
				<input type="hidden" name="page" value="<?php echo $activity_id; ?>" />
				<input type="hidden" name="source" value="<?php echo esc_attr( $source ); ?>" />		
				<input type="hidden" name="started" value="" />		
				<input type="hidden" name="pid" value="" />
				<input type="hidden" name="admin_seed" value="" />
				<input type="hidden" name="user_seed" value="" />
			</div>
		</div>
		</div>
		
		<?php
			// Path to follow
			$further_action_display = 'none';
			$further_action_class = '';

			if( have_rows('paths') ):
			echo '<div class="further-actions'.$further_action_class.'" style="display: '.$further_action_display.';">';
				echo '<h4 class="wow fadeInUp">Continue working with this thought</h4>';
				echo '<div class="path-selections">';
					while( have_rows('paths') ) : the_row();
						$path = get_sub_field('title');
						echo '<div class="path-selection bubble thin bubble-border round-small gray wow fadeInUp">';
						echo '<div class="inner text-dark-teal">';
							echo '<p>'.get_sub_field('description').'</p>';
							echo '<button class="submit bar submit-path" value="'.get_row_index().'">'.$path.' &raquo;</button><br />';
						echo '</div>';				
						echo '</div>';				
					endwhile;
				echo '</div>';
			echo '</div>';
			endif;
		?>

		<div class="form-item pre-seed">	
			<?php 
				// Pre Generated Responses
				if( have_rows('pre_generated_responses') ): 
				?>
					<div>
						<p><?php the_field('pre_generated_description'); ?></p>
						<?php			
							while( have_rows('pre_generated_responses') ) : the_row();
								$response = get_sub_field('response');
								echo '<button class="submit submit-initial-thought seed-admin round" value="'.get_row_index().'">'.$response.'</button> ';				
							endwhile;
						?>
					</div>
				<?php 
				endif; 
			?>
		</div>


		<div class="form-steps wow fadeIn">
			<?php
				/**
				 * Path to follow
				 */
				if( have_rows('paths') ):
					echo '<ol id="form-paths">';
					while( have_rows('paths') ) : the_row();	
						$path = get_row_index(); // Path being followed
						$questions_field = get_sub_field('questions');
						$max = is_array( $questions_field ) ? count( $questions_field ) : 0; // Max questions for this path
						
						echo '<li>';

						$display_path = 'none';
						$active_path = '';

						/**
						 * Questions
						 */
						if( have_rows('questions') ):
							
							echo '<ol class="path'.$active_path.'" data-path="'.$path.'" style="display: '.$display_path.';">';

							while( have_rows('questions') ) : the_row();	

								$row = get_row_index() + 1;
								$thought_name = 'thought_'.$path.'_'.$row;

								$display = 'none';
								$row_class = '';
								/*
								echo 'Last Question '.$last_question.' / ';
								echo 'Row '.($row + 1).' / ';
								echo 'Max '.$max.'<br />';
								*/
								$last = '';
								if($max == $row){ 
									$row_class .= ' last'; 
									$last = 1;
								}
							?>
								<li 
									data-question="<?php echo $row; ?>" 
									data-reference="<?php echo get_sub_field('reference'); ?>" 
									data-additional-reference="<?php echo get_sub_field('additional_reference'); ?>" 
									class="question-item<?php echo $row_class; ?>" style="display: <?php echo $display; ?>;">

										<div><?php echo get_sub_field('introduction'); ?></div>

										<div class="bubble blue round-bl">
										<div class="inner">
										
											<p class="text-entry">
												<label for="<?php echo $thought_name; ?>">
													<?php the_sub_field('question'); ?>
												</label>
												<textarea name="<?php echo $thought_name; ?>" data-question="<?php echo $row; ?>" data-path="<?php echo $path; ?>" class="required" placeholder="Your answer" required></textarea>
												<span class="validation"></span>
											</p>
											<div class="text-actions">
												<?php if($last == ''): ?>
													<button class="submit bar submit-thought" data-question="<?php echo $row; ?>" data-path="<?php echo $path; ?>">Submit &raquo;</button>
													<button class="submit bar continue-thought" data-question="<?php echo $row; ?>" data-path="<?php echo $path; ?>" style="display: none;">Continue &raquo;</button>
												<?php else: ?>
													<button class="submit bar submit-thought last" data-question="<?php echo $row; ?>" data-path="<?php echo $path; ?>">Submit &raquo;</button>
													<button class="submit bar continue-thought last" data-question="<?php echo $row; ?>" data-path="<?php echo $path; ?>" style="display: none;">View summary &raquo;</button>
												<?php endif; ?>
												</div>

										</div>
										</div>
								</li>
							<?php
							endwhile;
							echo '</ol>';
						endif;
						echo '</li>';
					endwhile;
					echo '</ol>';
				endif;
			?>
		</div>

		<div id="thought-end" style="display: none;">
			<div id="thought-save">
				<?php if(!is_user_logged_in()): ?>
					<div class="bubble round blue thin mb-3">
					<div class="inner bold text-center">
						<a class="append-thought-id text-white" href="/log-in/?redirect_to=<?php echo urlencode(site_url().'/my-account?action=save_thought_') ?>">Log in</a>
						or
						<a class="append-thought-id text-white" href="/sign-up/?action=save_thought_">register for an account</a>
						to save this thought to your account.
					</div>
					</div>
				<?php endif; ?>
			</div>
			<div id="thought-summary" class="mb-5"></div>
			<p class="text-right"><a class="button round" id="start-new-thought" href="<?php the_permalink(); ?>">Start a new thought &raquo;</a></p>
		</div>
	
	</form>

</div>

<?php if(get_field('show_other_responses')): ?>
<div class="wrap narrow">
	
	<div id="other-responses">
		<h3 class="wow fadeIn blue">What Others Are Saying</h3>
		<?php // Filled by mha_activity.js: the list holds per-visitor data (likes, nonces), so it is not page-cached. ?>
		<ol id="thoughts-submitted"></ol>
	</div>

</div>
<?php endif; ?>

<div id="temp-result-data" style="display: none;"></div>

<?php		
get_footer();

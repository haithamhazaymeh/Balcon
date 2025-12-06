<?php
/**
 * Footer Main File.
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */
global $wp_query;
$page_id = ($wp_query->is_posts_page) ? $wp_query->queried_object->ID : get_the_ID();
?>

<div class="clearfix"></div>

    <?php sawmall_template_load('templates/footer/footer.php', compact('page_id'));?>

</div>
<!--Page Wrapper-->

<!-- Search Popup -->
<div class="search-popup">
	<button class="close-search style-two"><span class="flaticon-multiply"></span></button>
	<button class="close-search"><span class="flaticon-up-arrow"></span></button>
	<?php echo esc_attr(get_template_part('searchform1')); ?>
</div>
<!-- End Header Search -->

<!--Scroll to top-->
<div class="scroll-to-toped scroll-to-target" data-target="html"><span class="fa fa-long-arrow-up"></span></div>

<?php wp_footer(); ?>
</body>
</html>

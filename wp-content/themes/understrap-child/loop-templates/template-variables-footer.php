<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
include(locate_template('inc/acf-variables.php'));
?>
<!-- compiled scripts -->
<script type="text/javascript">
jQuery(document).ready(function ($) {
	var nav = $('.navbar');
	var navicon = $('.navbar-toggler-icon i');
	var navdropdown = $('#navbarNavDropdown');
	// var stickyTop = $('.sticky-top');
	navicon.click(function(event){
		// reset
		navdropdown.removeClass('show');
		// toggle
		navicon.toggleClass('fa-bars fa-times');
		if (navicon.hasClass('fa-times')) {
			navdropdown.show();
		} else {
			navdropdown.hide();
		}
	});
    window.onscroll = function changeClass(){  
		var scrollPosY = window.pageYOffset | document.body.scrollTop;
		// var top_of_element = stickyTop.offset().top;
		// var bottom_of_element = stickyTop.offset().top + stickyTop.outerHeight();
		var bottom_of_screen = $(window).scrollTop() + $(window).innerHeight();
		var top_of_screen = $(window).scrollTop();
		// if element is top of screen
		// if (top_of_element == top_of_screen){
		// 	// add class
		// 	stickyTop.addClass('sticky-top-shadow');
		// } else {
		// 	// remove class
		// 	stickyTop.removeClass('sticky-top-shadow');
		// }
		// if scroll position is greater than 1px
		// if (scrollPosY >= 1) {
		// 	// add class
		// 	nav.addClass('navbar-scroll');
		// 	navdropdown.hide();
		// 	navicon.removeClass('fa-times');
		// 	navicon.addClass('fa-bars');
        // } else if(scrollPosY >= 0) {
		// 	// remove class
		// 	nav.removeClass('navbar-scroll');
		// 	nav.removeClass('navbar-refresh');
        // }
	}
	var hero = $( ".navbar-toggler" );
	var offset = hero.offset().top;
	if (offset > 100) {
		nav.addClass('navbar-refresh');
	}
});
</script>
<?php if (array('acf_fc_layout' => 'accordion')): ?>
	<!-- accordion -->
	<script>
	var acc = document.getElementsByClassName("accordion-header");
	var i;
	for (i = 0; i < acc.length; i++) {
	acc[i].addEventListener("click", function() {
		this.classList.toggle("active");
		var panel = this.nextElementSibling;
		if (panel.style.maxHeight) {
		panel.style.maxHeight = null;
		} else {
		panel.style.maxHeight = panel.scrollHeight + "px";
		} 
	});
	}
	</script>
<?php endif; ?>
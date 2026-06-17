<!-- <script src="{{asset('assets/js/jquery.min.js')}}"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
   <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
   <script src="{{asset('assets/js/owl.carousel.min.js')}}"></script>
   <script src="{{asset('assets/js/custom.js')}}"></script> -->

<!-- footerWrapper -->
<footer class="footerWrapper">
	<div class="container">
		<div class="row">
			<div class="col-md-10 col-md-offset-1 d-footer">
				<div class="col-md-5">
					<div class="footer-logo">
						<a href="/"><img src="{{asset('img/footer-logo-new.png')}}" class="img-responsive" alt=""></a>
					</div>
				</div>

				<div class="col-md-3 col-sm-6">
					<div class="footer-heading">
						<h3>Quick Links</h3>
					</div>

					<div class="footer-ul">
						<ul>
							<li><a href="/">Home</a></li>
							<li><a href="/about-us">About Us</a></li>
							<li><a href="/products">Products</a></li>
							<!--                            <li><a href="/news">In The News</a></li>-->
							<li><a href="/contact">Contact Us</a></li>
							<li><a href="/do-and-donts">Do’s & Don’ts</a></li>
						</ul>
					</div>
				</div>

				<div class="col-md-4 col-sm-6 align-top">
					<div class="footer-heading">
						<h3>Newsletter</h3>
					</div>

					<form class="search-wrapper cf" id="newsletter" method="POST">
						@csrf
						<input type="email" placeholder="Email" name="email" id="newsletterEmail" required style="box-shadow: none">
						<button type="submit" onclick="subscribe();" id="newsletter_button">Subscribe</button>

					</form>
					<span id="successnl"></span>
					<span id="dangernl"></span>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-10 col-md-offset-1">
				<div class="footer-btm">
					<p>&copy; 2019 - <?php echo date('Y');?> Unomax All rights reserved | Designed and Developed by <a href="https://www.firsteconomy.com/" target="_blank">First Economy</a></p>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- footerWrapper -->

<div id="sticky-anchor"></div>

<!--    Backto-top-->
<a id="button"></a>
<!--    Backto-top-->

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="{{asset('js/jquery.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/bootstrap.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/aos.js')}}" type="text/javascript"></script>
<script src="{{asset('js/bootstrap-select.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/jquery.mCustomScrollbar.concat.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/owl.carousel.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/TweenMax.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/ScrollMagic.min.js')}}" type="text/javascript"></script>
<script src="{{asset('js/slick.js')}}" type="text/javascript"></script>
<script src="{{asset('js/customAnimate.js')}}" type="text/javascript"></script>
<script src="{{asset('js/swiper.min.js')}}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js" type="text/javascript"></script>
<script src="{{asset('js/jquery.imgzoom.js')}}" type="text/javascript"></script>
<script src="{{asset('js/main.js')}}" type="text/javascript"></script>

<script>
	function NewTab() {
		window.open(
			"/products", "_self");
	}

	function NewTabTwo() {
		window.open(
			"/products", "_self");
	}

	function subscribe() {
		// alert();
		var flag = 0;
		var EmailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/i;
		var phonePattern = /^[0-9]*$/;
		var email = $('#newsletterEmail').val();
		var token = $("input[name='_token']").val();


		if (EmailPattern.test(email) && email != '' && email != null) {
			$('#newsletterEmail').removeClass('error');
		} else {
			$('#newsletterEmail').addClass('error');
			flag++;
			return false;
		}

		if (flag == 0) {
			$('#newsletter_button').attr('disabled', true);
			$('#newsletter_button').html('Please Wait..');
			var ajax_data = {
				email: email,
				_token: token
			}

			$.ajax({
				type: "POST",
				url: '/newsletter',
				data: ajax_data,
				headers: {
					'X-CSRF-TOKEN': token
				},
				success: function(result) {
					console.log(result);
					if (result == 1) {

						$('#newsletter_button').attr('disabled', false);
						$("#newsletter").trigger("reset");
						$('#newsletter_button').html('Submit');
						$('#successnl').html('<p class="alert alert-success">Subscribed Successfully !</p>');

					} else {
						$('#newsletter_button').attr('disabled', false);
						$("#newsletter").trigger("reset");
						$('#newsletter_button').html('Submit');
						$('#dangernl').html('<p class="alert alert-error">Something Went Wrong!</p>');
					}
					return true;
				},
				error: function() {
					$('#newsletter_button').attr('disabled', false);
					$("#newsletter").trigger("reset");
					$('#newsletter_button').html('Submit');
					$('#dangernl').html('<p class="alert alert-error">Something Went Wrong!</p>');
					return false;
				}
			});
		}
	}

	//    $(".xzoom").xzoom({
	// position: 'right'
	// });

	$("#searchText").keyup(function() {
		var filter = $(this).val();
		var count = 0;

		if (filter.length > 0) {
			$("#no-count").text('');
			filter = filter.toLowerCase();
			$(".filterName").each(function() {
				if (this.textContent.toLowerCase().includes(filter)) {
					$(this).parents('.filterData').show();
					count++;
				} else {
					$(this).parents('.filterData').fadeOut();
				}
			});

			$(".filter-count").show();

			var numberItems = count;
			$(".filter-count-text").text(count + " Results Found For: " + filter);
			if (count < 1) {
				$(".filter-count").hide();
				$("#no-count").text('No Result Found For ' + filter);
			} else {
				$("#no-count").text('');
				$(".filter-count").show();
			}
		} else {
			$(".filterData").show();
			$(".filter-count").hide();
			$("#no-count").text('');
		}
	});

	$("#searchTextMobile").keyup(function() {
		var filter = $(this).val();
		var count = 0;

		if (filter.length > 0) {
			$("#no-count2").text('');
			filter = filter.toLowerCase();
			$(".filterName").each(function() {
				if (this.textContent.toLowerCase().includes(filter)) {
					$(this).parents('.filterData').show();
					count++;
				} else {
					$(this).parents('.filterData').fadeOut();
				}
			});

			$(".filter-count").show();

			var numberItems = count;
			$(".filter-count-text").text(count + " Results Found For: " + filter);
			if (count < 1) {
				$(".filter-count").hide();
				$("#no-count2").text('No Result Found For ' + filter);
			} else {
				$("#no-count2").text('');
				$(".filter-count").show();
			}
		} else {
			$(".filterData").show();
			$(".filter-count").hide();
			$("#no-count2").text('');
		}
	});


	$("#searchList").keyup(function() {
		var filter = $(this).val();


		if (filter.length > 0) {
			$("#filter-list").removeClass('hidden');

			filter = filter.toLowerCase();

			$(".product-name-list").each(function() {
				if (this.textContent.toLowerCase().includes(filter)) {
					$(this).parents('#filter-product').show();
				} else {
					$(this).parents('#filter-product').fadeOut();
				}
			});
		} else {
			$("#filter-list").addClass('hidden');
		}
	});

	$("#searchListMobile").keyup(function() {
		var filter = $(this).val();


		if (filter.length > 0) {
			$("#filter-list-mobile").removeClass('hidden');

			filter = filter.toLowerCase();

			$(".product-name-list").each(function() {
				if (this.textContent.toLowerCase().includes(filter)) {
					$(this).parents('#filter-product-mobile').show();
				} else {
					$(this).parents('#filter-product-mobile').fadeOut();
				}
			});
		} else {
			$("#filter-list-mobile").addClass('hidden');
		}
	});

</script>

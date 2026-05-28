"use strict";
jQuery(function($){
	var $header = $("#site-header");
	var $mobileBtn = $("#btn-mobile-menu");
	var $mobileMenu = $("#mobile-menu-dropdown");
	var getMiniCart = function(){
		return $("#min-cart-content");
	};
	var isMobileCartDirectLink = function(){
		return window.matchMedia("(max-width: 768px)").matches;
	};

	var updateHeaderScrolledState = function(){
		if($header.length === 0){
			return;
		}
		if($(window).scrollTop() > 20){
			$header.addClass("is-scrolled");
		}else{
			$header.removeClass("is-scrolled");
		}
	};
	updateHeaderScrolledState();
	$(window).on("scroll", updateHeaderScrolledState);

	$(document).on("mouseenter focusin", "#site-header-cart", function(){
		if(isMobileCartDirectLink()){
			return;
		}
		var $miniCart = getMiniCart();
		if(!$miniCart.length){
			return;
		}
		$miniCart.addClass("active").attr("aria-hidden", "false");
	});

	$(document).on("click", "#site-header-cart .cart-contents", function(){
		if(!isMobileCartDirectLink()){
			return;
		}
		var $miniCart = getMiniCart();
		if($miniCart.length){
			$miniCart.removeClass("active").attr("aria-hidden", "true");
		}
		window.location.href = this.href;
	});

	$(document).on("mouseleave", "#site-header-cart", function(){
		var $miniCart = getMiniCart();
		if(!$miniCart.length){
			return;
		}
		$miniCart.removeClass("active").attr("aria-hidden", "true");
	});

	var initMobileSubmenus = function(){
		if(!$mobileMenu.length){
			return;
		}
		$mobileMenu.find(".menu-item-has-children").each(function(index){
			var $item = $(this);
			var $subMenu = $item.children(".sub-menu");
			if($subMenu.length === 0){
				return;
			}
			if($item.children(".mobile-submenu-toggle").length === 0){
				$item.append('<button type="button" class="mobile-submenu-toggle" aria-expanded="false" aria-label="Toggle submenu"></button>');
			}
			$item.removeClass("is-open");
			$subMenu.hide();
		});
	};
	initMobileSubmenus();

	$mobileMenu.on("click", ".mobile-submenu-toggle", function(e){
		e.preventDefault();
		e.stopPropagation();
		var $button = $(this);
		var $item = $button.closest(".menu-item-has-children");
		var $sub = $item.children(".sub-menu");
		var isOpen = $item.hasClass("is-open");
		if(isOpen){
			$item.removeClass("is-open");
			$button.attr("aria-expanded", "false");
			$sub.stop(true, true).slideUp(180);
			return;
		}
		$item.addClass("is-open");
		$button.attr("aria-expanded", "true");
		$sub.stop(true, true).slideDown(180);
	});

	var closeMobileMenu = function(){
		$mobileMenu.removeClass("active").attr("aria-hidden", "true");
		$mobileBtn.removeClass("active").attr("aria-expanded", "false");
		$mobileMenu.find(".menu-item-has-children.is-open").removeClass("is-open").children(".sub-menu").hide();
		$mobileMenu.find(".mobile-submenu-toggle").attr("aria-expanded", "false");
	};

	$mobileBtn.on("click", function(){
		var isActive = $mobileMenu.hasClass("active");
		if(isActive){
			closeMobileMenu();
			return;
		}
		$mobileMenu.addClass("active").attr("aria-hidden", "false");
		$mobileBtn.addClass("active").attr("aria-expanded", "true");
	});

	$(document).on("click", function(e){
		var $target = $(e.target);
		if($mobileMenu.length && !$target.closest("#mobile-menu-dropdown, #btn-mobile-menu").length){
			closeMobileMenu();
		}
		var $miniCart = getMiniCart();
		if($miniCart.length && !$target.closest("#site-header-cart").length){
			$miniCart.removeClass("active").attr("aria-hidden", "true");
		}
	});

	$(document).on("keydown", function(e){
		if(e.key === "Escape"){
			closeMobileMenu();
			var $miniCart = getMiniCart();
			if($miniCart.length){
				$miniCart.removeClass("active").attr("aria-hidden", "true");
			}
		}
	});

	$(document.body).on("updated_wc_div", function(){
		$(document.body).trigger("wc_fragment_refresh");
	});

	$(window).on("resize", function(){
		if($(window).width() > 768){
			closeMobileMenu();
		}
	});

	var proSettings = window.lymosProSettings || {};
	var $backToTop = $(proSettings.backToTopSelector || ".lymos-back-to-top");
	if(proSettings.isPro && proSettings.backToTopEnabled && $backToTop.length){
		var triggerOffset = parseInt(proSettings.backToTopTriggerPx, 10);
		if(isNaN(triggerOffset)){
			triggerOffset = 240;
		}

		var syncBackToTopState = function(){
			if($(window).scrollTop() > triggerOffset){
				$backToTop.addClass("is-visible");
			}else{
				$backToTop.removeClass("is-visible");
			}
		};

		syncBackToTopState();
		$(window).on("scroll", syncBackToTopState);
		$backToTop.on("click", function(){
			window.scrollTo({
				top: 0,
				behavior: "smooth"
			});
		});
	}

	var normalizeQty = function(value, fallback){
		var parsed = parseFloat(value);
		if(isNaN(parsed)){
			return fallback;
		}
		return parsed;
	};

	$(document).on("click", ".los-qty-btn", function(e){
		e.preventDefault();
		var $button = $(this);
		var $wrapper = $button.closest(".los-qty-wrap");
		var $input = $wrapper.find("input.qty");
		if($input.length === 0 || $input.is(":disabled")){
			return;
		}

		var current = normalizeQty($input.val(), 0);
		var step = normalizeQty($input.attr("step"), 1);
		var min = normalizeQty($input.attr("min"), 0);
		var maxAttr = $input.attr("max");
		var max = maxAttr !== "" && typeof maxAttr !== "undefined" ? normalizeQty(maxAttr, current + step) : null;

		if($button.hasClass("los-qty-btn-plus")){
			current += step;
		}else{
			current -= step;
		}

		if(current < min){
			current = min;
		}
		if(max !== null && current > max){
			current = max;
		}

		var precision = (step.toString().split(".")[1] || "").length;
		if(precision > 0){
			current = current.toFixed(precision);
		}

		$input.val(current).trigger("change");
		$input.closest("form.woocommerce-cart-form").find("button[name='update_cart']").trigger("click");
	});

	/* woocommerce product start */
	const $gallery = $("#wpi-gallery-box");
	if($gallery.length){
		$gallery.slick({});
	}

	var device_width = $(window).width(),
		is_vertical = true,
		verticalSwiping = true,
		slidesToShow = 4;
	if(device_width <= 768){
		is_vertical = false;
		verticalSwiping = false;
		slidesToShow = 4;
	}

	var $thumb = $("#wpi-image-thumb");
	if($thumb.length){
		$thumb.slick({
	    	dots: false,
	    	vertical: is_vertical,
	    	verticalSwiping: verticalSwiping,
	    	slidesToShow: slidesToShow,
	    	infinite: false,
	    });

	    $thumb.on("click", ".slick-slide", function(){
	    	var $this = $(this);
	    	$thumb.find(".slick-slide").removeClass("active");
	    	$this.addClass("active");
	    	var index = $this.data("slick-index");
	    	$gallery.slick("slickGoTo", index);

	    	var $current_target = $gallery.find(".slick-current");
	        var img_src = $current_target.find("img").attr("src");
	        $("#wpi-max img").attr("src", img_src);
	    });

	    var $target_obj = $thumb.find(".wpi-image-item");
	    if($target_obj.length > 0){
	    	$($target_obj[0]).click();
	    }
	}

	var onMoveAction = function(){
		var $shade = $("#wpi-fd"),
			$max = $("#wpi-max"),
			$container = $("#wpi-image-gallery");
		if(!$shade.length || !$max.length || !$container.length){
			return;
		}
		var shade_width = $shade.width(),
			shade_height = $shade.height(),
			max_width = $max.width(),
			max_height = $max.height(),
			$img = $max.find("img"),
			img_width = $img.width(),
			img_height = $img.height(),
			container_width = $container.width(),
			container_height = $container.height();
		var rate_x = max_width / shade_width,
			rate_y = max_height / shade_height;

		if(!img_width || !img_height){
			return;
		}

		$container.hover(function() {
        	$shade.addClass("active");
        	$max.addClass("active");
      	}, function() {
        	$shade.removeClass("active");
        	$max.removeClass("active");
      	}).mousemove(function(e) {
        	var x = e.pageX,
          		y = e.pageY;

        	$shade.offset({
          		top: y - shade_height / 2,
          		left: x - shade_width / 2
        	});

        	var cur = $shade.position(),
          		_top = cur.top,
          		_left = cur.left,
          		hdiffer = container_height - shade_height,
          		wdiffer = container_width - shade_width;

        	if (_top < 0){
        		_top = 0;
        	} else if (_top > hdiffer){
        		_top = hdiffer;
        	}
        	if (_left < 0){
        		_left = 0;
        	} else if (_left > wdiffer){
        		_left = wdiffer;
        	}

        	$shade.css({
			  	top: _top,
			  	left: _left
			});
        	$img.css({
          		top: - (rate_y * _top),
          		left: - (rate_x * _left)
        	});
      });
	};
	if(device_width > 768){
		onMoveAction();
	}
	/* woocommerce product end */
});



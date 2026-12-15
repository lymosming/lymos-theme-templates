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
		var $wrapper = $button.closest(".los-qty-wrap, .los-qty-control, .quantity");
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
	var syncVariationButtons = function($form){
		$form.find(".los-variation-row").each(function(){
			var $row = $(this);
			var $select = $row.find("select");
			var currentValue = $select.val();

			$row.find(".los-variation-option").each(function(){
				var $optionButton = $(this);
				var value = $optionButton.data("value");
				var $nativeOption = $select.find("option").filter(function(){
					return $(this).attr("value") === String(value);
				});
				var isDisabled = $nativeOption.length === 0 || $nativeOption.is(":disabled");
				var isActive = String(currentValue) === String(value);

				$optionButton
					.toggleClass("active", isActive)
					.toggleClass("is-disabled", isDisabled)
					.prop("disabled", isDisabled)
					.attr("aria-checked", isActive ? "true" : "false");
			});
		});
	};

	$(document).on("click", ".los-variation-option", function(e){
		e.preventDefault();
		var $button = $(this);
		if($button.prop("disabled")){
			return;
		}
		var $row = $button.closest(".los-variation-row");
		var $select = $row.find("select");
		$select.val($button.data("value")).trigger("change");
		syncVariationButtons($button.closest("form.variations_form"));
	});

	$(document).on("change", ".los-native-variation-select", function(){
		syncVariationButtons($(this).closest("form.variations_form"));
	});

	$(document).on("woocommerce_update_variation_values reset_data", "form.variations_form", function(){
		syncVariationButtons($(this));
	});

	$("form.variations_form").each(function(){
		syncVariationButtons($(this));
	});

	var enhanceQtyControls = function(context){
		$(context).find("form.cart .quantity").each(function(){
			var $quantity = $(this);
			var $input = $quantity.find("input.qty").first();
			if(!$input.length || $quantity.closest(".los-qty-control").length || $quantity.hasClass("los-qty-enhanced")){
				return;
			}
			$quantity.addClass("los-qty-enhanced");
			$input.before('<button type="button" class="los-qty-btn los-qty-btn-minus" aria-label="Decrease quantity">-</button>');
			$input.after('<button type="button" class="los-qty-btn los-qty-btn-plus" aria-label="Increase quantity">+</button>');
		});
	};
	enhanceQtyControls(document);
	$(document.body).on("found_variation wc_fragments_refreshed updated_wc_div", function(){
		enhanceQtyControls(document);
	});

	var initProductGallery = function(){
		$("[data-lymos-gallery]").each(function(){
			var $galleryRoot = $(this);
			var $slides = $galleryRoot.find("[data-lymos-gallery-slide]");
			var $thumbs = $galleryRoot.find("[data-lymos-gallery-thumb]");
			var $lightbox = $galleryRoot.find("[data-lymos-gallery-lightbox]");
			var $lightboxImage = $galleryRoot.find("[data-lymos-gallery-lightbox-image]");
			var currentIndex = 0;

			if(!$slides.length){
				return;
			}

			var getCurrentSlide = function(){
				return $slides.eq(currentIndex);
			};

			var refreshLightboxSource = function(){
				var $slide = getCurrentSlide();
				var $image = $slide.find("img").first();
				var imageSrc = $slide.data("large-src") || $image.attr("src");

				$lightboxImage.attr({
					src: imageSrc,
					alt: $image.attr("alt") || ""
				});
			};

			var goTo = function(index){
				if(index < 0){
					index = $slides.length - 1;
				}
				if(index >= $slides.length){
					index = 0;
				}

				currentIndex = index;
				$slides.removeClass("active").eq(currentIndex).addClass("active");
				$thumbs.removeClass("active").attr("aria-current", "false").eq(currentIndex).addClass("active").attr("aria-current", "true");
				refreshLightboxSource();
			};

			$galleryRoot.on("click", "[data-lymos-gallery-thumb]", function(){
				goTo(parseInt($(this).data("index"), 10) || 0);
			});

			$galleryRoot.on("click", "[data-lymos-gallery-prev]", function(e){
				e.preventDefault();
				goTo(currentIndex - 1);
			});

			$galleryRoot.on("click", "[data-lymos-gallery-next]", function(e){
				e.preventDefault();
				goTo(currentIndex + 1);
			});

			$galleryRoot.on("click", "[data-lymos-gallery-lightbox-open]", function(){
				$lightbox.addClass("active").attr("aria-hidden", "false");
				$("body").addClass("wpi-lightbox-open");
				refreshLightboxSource();
			});

			$galleryRoot.on("click", "[data-lymos-gallery-lightbox-close]", function(){
				$lightbox.removeClass("active").attr("aria-hidden", "true");
				$("body").removeClass("wpi-lightbox-open");
			});

			$lightbox.on("click", function(e){
				if($(e.target).is($lightbox)){
					$lightbox.removeClass("active").attr("aria-hidden", "true");
					$("body").removeClass("wpi-lightbox-open");
				}
			});

			$(document).on("keydown", function(e){
				if(!$lightbox.hasClass("active")){
					return;
				}
				if(e.key === "Escape"){
					$lightbox.removeClass("active").attr("aria-hidden", "true");
					$("body").removeClass("wpi-lightbox-open");
				}
				if(e.key === "ArrowLeft"){
					goTo(currentIndex - 1);
				}
				if(e.key === "ArrowRight"){
					goTo(currentIndex + 1);
				}
			});

			goTo(0);
		});
	};
	initProductGallery();

	$(document).on("found_variation", "form.variations_form", function(e, variation){
		if(!variation || !variation.image || !variation.image.src){
			return;
		}
		var $galleryRoot = $("[data-lymos-gallery]").first();
		var $firstSlide = $galleryRoot.find("[data-lymos-gallery-slide]").first();
		var $firstThumb = $galleryRoot.find("[data-lymos-gallery-thumb]").first();

		$firstSlide.data("large-src", variation.image.full_src || variation.image.src);
		$firstSlide.find("img").attr({
			src: variation.image.src,
			alt: variation.image.alt || variation.image.title || ""
		});
		$firstThumb.find("img").attr({
			src: variation.image.gallery_thumbnail_src || variation.image.thumb_src || variation.image.src,
			alt: variation.image.alt || variation.image.title || ""
		});
		$firstThumb.trigger("click");
	});
	/* woocommerce product end */
});



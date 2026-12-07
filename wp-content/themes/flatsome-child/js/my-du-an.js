
/* =====================================================
   DigiSky Projects Slider – jQuery Carousel
   Slider cho 5 hình ảnh dự án nổi bật (chạy từng cột)
   - Desktop (>1024px): 5 cột, cột giữa to nhất
   - Tablet (849-1024px): 3 cột, cột giữa to nhất
   - Mobile (<849px): 1 cột duy nhất
   - Chạy từng cột một, vòng lặp vô hạn (loop)
   - Click vào card bên cạnh để di chuyển
===================================================== */

(function ($) {
  "use strict";

  // =====================================================
  // CONFIG
  // =====================================================
  var AUTO_PLAY_INTERVAL = 3000; // ms giữa mỗi lần trượt
  var TRANSITION_DURATION = 600; // ms cho animation trượt

  // Card classes theo số lượng hiển thị
  var CARD_CLASSES_5 = [
    "ds-card-1", // far left
    "ds-card-2", // mid left
    "ds-card-3", // center (biggest)
    "ds-card-4", // mid right
    "ds-card-5", // far right
  ];

  var CARD_CLASSES_3 = [
    "ds-card-1", // left
    "ds-card-3", // center (biggest)
    "ds-card-5", // right
  ];

  var CARD_CLASSES_1 = [
    "ds-card-3", // chỉ hiện center
  ];

  // =====================================================
  // Hàm lấy config theo viewport width
  // =====================================================
  function getResponsiveConfig() {
    var w = $(window).width();
    if (w > 1024) {
      return { visibleCount: 5, cardClasses: CARD_CLASSES_5 };
    } else if (w >= 849) {
      return { visibleCount: 3, cardClasses: CARD_CLASSES_3 };
    } else {
      return { visibleCount: 1, cardClasses: CARD_CLASSES_1 };
    }
  }

  // =====================================================
  // SLIDER CLASS
  // =====================================================
  function DSProjectSlider($row) {
    this.$row = $row;
    this.$items = $row.find(".ds-card-item");
    this.totalItems = this.$items.length;
    this.currentIndex = 0;
    this.isAnimating = false;
    this.autoPlayTimer = null;

    // Lấy config responsive
    var config = getResponsiveConfig();
    this.visibleCount = config.visibleCount;
    this.cardClasses = config.cardClasses;

    // Lưu tất cả items
    this.allItems = [];
    var self = this;
    this.$items.each(function () {
      self.allItems.push($(this));
    });

    if (this.totalItems <= 1) {
      this._assignCardClasses();
      return;
    }

    this._init();
  }

  DSProjectSlider.prototype._init = function () {
    var self = this;

    // Wrap items trong slider container
    this.$row.addClass("ds-slider-initialized");

    // Tạo track chứa items
    this.$track = $('<div class="ds-slider-track"></div>');
    this.$items.appendTo(this.$track);
    this.$row.append(this.$track);

    // Hiện items đang visible
    this._updateVisibleItems(false);

    // Bind click navigation
    this._bindClickNavigation();

    // Auto-play
    this._startAutoPlay();

    // Pause on hover
    this.$row.on("mouseenter", function () {
      self._stopAutoPlay();
    });
    this.$row.on("mouseleave", function () {
      self._startAutoPlay();
    });

    // Responsive: khi resize, cập nhật lại
    var resizeTimer;
    $(window).on("resize", function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        var newConfig = getResponsiveConfig();
        if (newConfig.visibleCount !== self.visibleCount) {
          self.visibleCount = newConfig.visibleCount;
          self.cardClasses = newConfig.cardClasses;
          self.currentIndex = 0;
          self._updateVisibleItems(false);
          self._stopAutoPlay();
          self._startAutoPlay();
        }
      }, 250);
    });

    // Khi tab change, re-init
    var $panel = this.$row.closest(".panel");
    if ($panel.length) {
      var $tabContainer = $panel.closest(".tabbed-content");
      if ($tabContainer.length) {
        $tabContainer.find(".nav a").on("click", function () {
          setTimeout(function () {
            if ($panel.hasClass("active")) {
              self.currentIndex = 0;
              var cfg = getResponsiveConfig();
              self.visibleCount = cfg.visibleCount;
              self.cardClasses = cfg.cardClasses;
              self._updateVisibleItems(false);
              self._startAutoPlay();
            } else {
              self._stopAutoPlay();
            }
          }, 100);
        });
      }
    }
  };

  // =====================================================
  // Lấy item theo index với wrap-around (vòng lặp)
  // =====================================================
  DSProjectSlider.prototype._getWrappedIndex = function (index) {
    return ((index % this.totalItems) + this.totalItems) % this.totalItems;
  };

  // =====================================================
  // Gán lớp card cho các items hiện đang hiển thị
  // =====================================================
  DSProjectSlider.prototype._assignCardClasses = function () {
    // Xóa hết card classes cũ trên tất cả items
    var allClasses = CARD_CLASSES_5.join(" ");
    this.$row.find(".ds-card-item").removeClass(allClasses);

    // Gán card classes mới cho visible items
    for (var i = 0; i < this.visibleCount && i < this.totalItems; i++) {
      var realIndex = this._getWrappedIndex(this.currentIndex + i);
      $(this.allItems[realIndex]).addClass(this.cardClasses[i]);
    }
  };

  // =====================================================
  // Reassign card classes (dùng chung cho slideNext/Prev)
  // =====================================================
  DSProjectSlider.prototype._reassignCardClasses = function () {
    var allClasses = CARD_CLASSES_5.join(" ");
    this.$row.find(".ds-card-item").removeClass(allClasses);

    for (var i = 0; i < this.visibleCount; i++) {
      var realIdx = this._getWrappedIndex(this.currentIndex + i);
      $(this.allItems[realIdx]).addClass(this.cardClasses[i]);
    }
  };

  // =====================================================
  // Bind click vào các card bên cạnh để di chuyển
  // =====================================================
  DSProjectSlider.prototype._bindClickNavigation = function () {
    var self = this;

    this.$row.on("click", ".ds-card-item", function (e) {
      var $clicked = $(this);

      // Nếu click vào card giữa (ds-card-3), không làm gì
      if ($clicked.hasClass("ds-card-3")) {
        return;
      }

      // Tạm dừng auto-play khi user click
      self._stopAutoPlay();

      // 5-card mode
      if (self.visibleCount === 5) {
        if ($clicked.hasClass("ds-card-1")) {
          self.slidePrev(function () {
            self.slidePrev(function () {
              self._startAutoPlay();
            });
          });
          return;
        }
        if ($clicked.hasClass("ds-card-2")) {
          self.slidePrev(function () {
            self._startAutoPlay();
          });
          return;
        }
        if ($clicked.hasClass("ds-card-4")) {
          self.slideNext(function () {
            self._startAutoPlay();
          });
          return;
        }
        if ($clicked.hasClass("ds-card-5")) {
          self.slideNext(function () {
            self.slideNext(function () {
              self._startAutoPlay();
            });
          });
          return;
        }
      }

      // 3-card mode
      if (self.visibleCount === 3) {
        if ($clicked.hasClass("ds-card-1")) {
          self.slidePrev(function () {
            self._startAutoPlay();
          });
          return;
        }
        if ($clicked.hasClass("ds-card-5")) {
          self.slideNext(function () {
            self._startAutoPlay();
          });
          return;
        }
      }
    });
  };

  // =====================================================
  // Cập nhật items hiển thị
  // =====================================================
  DSProjectSlider.prototype._updateVisibleItems = function (animate) {
    var allClasses =
      CARD_CLASSES_5.join(" ") +
      " ds-slide-visible ds-slide-entering ds-slide-exiting ds-slide-exiting-left ds-slide-exiting-right ds-slide-entering-left ds-slide-entering-right";

    // Ẩn tất cả
    this.$row.find(".ds-card-item").each(function () {
      $(this).removeClass(allClasses).css({ display: "none", opacity: 0 });
    });

    // Hiện visible items
    for (var i = 0; i < this.visibleCount; i++) {
      var realIndex = this._getWrappedIndex(this.currentIndex + i);
      var $item = $(this.allItems[realIndex]);
      $item
        .css({ display: "", opacity: 1 })
        .addClass("ds-slide-visible")
        .addClass(this.cardClasses[i]);
    }

    this._reorderDOM();
  };

  // =====================================================
  // Sắp xếp lại DOM order
  // =====================================================
  DSProjectSlider.prototype._reorderDOM = function () {
    for (var i = 0; i < this.visibleCount; i++) {
      var realIndex = this._getWrappedIndex(this.currentIndex + i);
      this.allItems[realIndex].css("order", i);
    }
  };

  // =====================================================
  // Slide sang phải (next) – trượt 1 cột
  // =====================================================
  DSProjectSlider.prototype.slideNext = function (callback) {
    if (this.isAnimating) return;
    this.isAnimating = true;

    var self = this;

    // Item đang ở vị trí đầu tiên (sẽ bị ẩn đi)
    var exitIndex = this._getWrappedIndex(this.currentIndex);
    var $exitItem = $(this.allItems[exitIndex]);

    // Item mới sẽ xuất hiện ở cuối
    var enterIndex = this._getWrappedIndex(
      this.currentIndex + this.visibleCount
    );
    var $enterItem = $(this.allItems[enterIndex]);

    // Animate exit
    $exitItem.addClass("ds-slide-exiting-left");

    // Hiện item mới
    $enterItem
      .css({ display: "", opacity: 0 })
      .addClass("ds-slide-entering-right ds-slide-visible");

    // Trigger reflow
    $enterItem[0].offsetHeight;
    $enterItem.css({ opacity: 1 });

    // Cập nhật index
    this.currentIndex = this._getWrappedIndex(this.currentIndex + 1);

    // Reassign card classes
    this._reassignCardClasses();
    this._reorderDOM();

    // Sau khi animation xong
    setTimeout(function () {
      $exitItem
        .removeClass("ds-slide-exiting-left ds-slide-visible")
        .css({ display: "none", opacity: 0 });
      $enterItem.removeClass("ds-slide-entering-right");
      self.isAnimating = false;

      if (typeof callback === "function") {
        callback();
      }
    }, TRANSITION_DURATION);
  };

  // =====================================================
  // Slide sang trái (prev) – trượt 1 cột
  // =====================================================
  DSProjectSlider.prototype.slidePrev = function (callback) {
    if (this.isAnimating) return;
    this.isAnimating = true;

    var self = this;

    // Item đang ở vị trí cuối (sẽ bị ẩn đi)
    var exitIndex = this._getWrappedIndex(
      this.currentIndex + this.visibleCount - 1
    );
    var $exitItem = $(this.allItems[exitIndex]);

    // Item mới sẽ xuất hiện ở đầu
    var enterIndex = this._getWrappedIndex(this.currentIndex - 1);
    var $enterItem = $(this.allItems[enterIndex]);

    // Animate exit
    $exitItem.addClass("ds-slide-exiting-right");

    // Hiện item mới
    $enterItem
      .css({ display: "", opacity: 0 })
      .addClass("ds-slide-entering-left ds-slide-visible");

    // Trigger reflow
    $enterItem[0].offsetHeight;
    $enterItem.css({ opacity: 1 });

    // Cập nhật index
    this.currentIndex = this._getWrappedIndex(this.currentIndex - 1);

    // Reassign card classes
    this._reassignCardClasses();
    this._reorderDOM();

    setTimeout(function () {
      $exitItem
        .removeClass("ds-slide-exiting-right ds-slide-visible")
        .css({ display: "none", opacity: 0 });
      $enterItem.removeClass("ds-slide-entering-left");
      self.isAnimating = false;

      if (typeof callback === "function") {
        callback();
      }
    }, TRANSITION_DURATION);
  };

  // =====================================================
  // Auto-play
  // =====================================================
  DSProjectSlider.prototype._startAutoPlay = function () {
    var self = this;
    this._stopAutoPlay();
    this.autoPlayTimer = setInterval(function () {
      self.slideNext();
    }, AUTO_PLAY_INTERVAL);
  };

  DSProjectSlider.prototype._stopAutoPlay = function () {
    if (this.autoPlayTimer) {
      clearInterval(this.autoPlayTimer);
      this.autoPlayTimer = null;
    }
  };

  // =====================================================
  // Cleanup animated attributes/styles inside entry-content
  // =====================================================
  function cleanEntryContentCols() {
    var $els = $(".entry-content").find('[class*="col-"] , .col, .ds-gallery-item');
    if (!$els.length) return;

    $els.each(function () {
      var $el = $(this);

      // Remove data-* attributes used by animation libraries
      $el.removeAttr(
        "data-animate data-animate-transition data-animate-transform data-animated data-animate-once"
      );

      // Remove inline animation/transition declarations from style attribute
      var style = $el.attr("style") || "";
      style = style.replace(/(?:^|;)\s*animation-delay\s*:[^;]+;?/gi, "");
      style = style.replace(/(?:^|;)\s*transition-delay\s*:[^;]+;?/gi, "");
      style = style.replace(/(?:^|;)\s*animation(?:-[^:]+)?\s*:[^;]+;?/gi, "");
      style = style.replace(/(?:^|;)\s*transition(?:-[^:]+)?\s*:[^;]+;?/gi, "");
      style = style.replace(/;{2,}/g, ";");
      style = $.trim(style.replace(/;\s*$/, ""));
      if (style) {
        $el.attr("style", style);
      } else {
        $el.removeAttr("style");
      }

      // Also clear via css to ensure browsers drop computed values
      $el.css({
        "animation-delay": "",
        "transition-delay": "",
        "animation-name": "",
        "animation-duration": "",
        "animation-iteration-count": "",
      });

      // Remove common animation-related classes
      $el.removeClass(function (index, className) {
        return (
          (className.match(/(^|\s)(animated|anim|fadeIn\w*|fadeOut\w*|flip\w*|zoom\w*|slide\w*|wow)\S*/g) || [])
        ).join(" ");
      });
    });
  }

  // =====================================================
  // INITIALIZATION – DOM Ready
  // =====================================================
  $(document).ready(function () {
    setTimeout(function () {
      // Remove unwanted animation attributes/styles inside entry-content
      try {
        cleanEntryContentCols();
      } catch (e) {}
      $(".ds-top-projects-section .ds-cards-row").each(function () {
        var slider = new DSProjectSlider($(this));
        $(this).data("dsSlider", slider);
      });
    }, 500);
  });
})(jQuery);
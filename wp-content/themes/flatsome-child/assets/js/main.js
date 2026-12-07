/* =====================================================
   Xử lý khi scroll qua màn hình thì thêm section-active class
===================================================== */

(function ($) {
  'use strict';

  function addHeaderLanguageSwitcher() {
    if ($(window).width() < 850) {
      $('.header-main .header-language').remove();
      return;
    }

    var $switcher = $('.header-top .thai-van-language-switcher').first();
    var $right = $('.header-main .flex-right').first();

    if (!$switcher.length || !$right.length || $right.find('.header-language').length) {
      return;
    }

    var $language = $('<div>', {
      class: 'header-language'
    }).append($switcher.clone(true, true));

    $right.prepend($language);
  }

  $(function () {
    addHeaderLanguageSwitcher();
  });

  var resizeTimer;
  $(window).on('resize', function () {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(addHeaderLanguageSwitcher, 150);
  });

})(jQuery);
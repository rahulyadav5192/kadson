$(function () {
  var link = document.location.href.split('/');
  var currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
  var bestMatch = null;
  var bestLength = -1;

  $('.nav-sidebar a.nav-link[href]').each(function () {
    var href = $(this).attr('href');
    if (!href || href === '#') return;

    var linkPath = new URL(href, window.location.origin).pathname.replace(/\/+$/, '') || '/';

    var isExact = currentPath === linkPath;
    var isChild = currentPath.indexOf(linkPath + '/') === 0;

    if (isExact || isChild) {
      if (linkPath.length > bestLength) {
        bestLength = linkPath.length;
        bestMatch = $(this);
      }
    }
  });

  $('.nav-sidebar .nav-link').removeClass('active');
  $('.nav-sidebar .nav-item').removeClass('active menu-open');

  if (bestMatch) {
    bestMatch.addClass('active');
    bestMatch.parent().addClass('active');
    bestMatch.closest('li.has-treeview').addClass('active menu-open');
  }

  // Force exact behavior for categories vs sub-categories so both are never active together.
  var categoriesLink = $('.nav-sidebar a.nav-link[href$="/web-admin/categories"]');
  var subCategoriesLink = $('.nav-sidebar a.nav-link[href$="/web-admin/sub-categories"]');

  if (currentPath === '/web-admin/categories' || currentPath.indexOf('/web-admin/categories/') === 0) {
    categoriesLink.addClass('active').parent().addClass('active');
    subCategoriesLink.removeClass('active').parent().removeClass('active');
  }

  if (currentPath === '/web-admin/sub-categories' || currentPath.indexOf('/web-admin/sub-categories/') === 0) {
    subCategoriesLink.addClass('active').parent().addClass('active');
    categoriesLink.removeClass('active').parent().removeClass('active');
  }

  $('.super-menu').removeClass('active');
  $('.menu-open .super-menu').addClass("active");

  if (link[4] == 'meta-tags' && link[5] == 'category') {
    $('#custom-tabs-two-home-tab').removeClass('active');
  }

  if (link[4] == 'meta-tags' && link[5] == 'item') {
    $('#custom-tabs-two-home-tab').removeClass('active');
  }

  if (link[4] == 'meta-tags' && link[5] == 'blog') {
    $('#custom-tabs-two-home-tab').removeClass('active');
  }
  if (link[4] == 'meta-tags' && link[5] == 'artist-category') {
    $('#custom-tabs-two-home-tab').removeClass('active');
  }
  if (link[4] == 'meta-tags' && link[5] == 'blog-category') {
    $('#custom-tabs-two-home-tab').removeClass('active');
  }

});
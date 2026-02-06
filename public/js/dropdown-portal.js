(function(){
  // Dropdown portal: moves dropdown menus to document.body to avoid being
  // clipped by ancestor stacking contexts (transforms/overflow).
  // Supports Bootstrap events (`show.bs.dropdown`) and generic toggles
  // (data-mdb-toggle, .dropdown-toggle) used in this project.

  function positionMenu(toggleEl, menu) {
    if (!toggleEl || !menu) return;
    var rect = toggleEl.getBoundingClientRect();
    var top = rect.bottom + window.scrollY;
    var left = rect.left + window.scrollX;
    var minW = rect.width;
    menu.style.position = 'absolute';
    menu.style.top = top + 'px';
    menu.style.left = left + 'px';
    menu.style.minWidth = (minW) + 'px';
    menu.style.zIndex = 99999;
  }

  function moveMenuToBody(menu) {
    if (!menu || menu.__portalMoved) return;
    menu.__portalMoved = true;
    menu.__portalPlaceholder = document.createComment('dropdown-portal-placeholder');
    if (menu.parentNode) menu.parentNode.insertBefore(menu.__portalPlaceholder, menu);
    document.body.appendChild(menu);
  }

  function restoreMenu(menu) {
    if (!menu || !menu.__portalMoved) return;
    if (menu.__portalOnMove){
      window.removeEventListener('scroll', menu.__portalOnMove, true);
      window.removeEventListener('resize', menu.__portalOnMove);
      menu.__portalOnMove = null;
    }
    var placeholder = menu.__portalPlaceholder;
    if (placeholder && placeholder.parentNode){
      placeholder.parentNode.insertBefore(menu, placeholder);
      placeholder.parentNode.removeChild(placeholder);
    }
    menu.style.position = '';
    menu.style.top = '';
    menu.style.left = '';
    menu.style.minWidth = '';
    menu.style.zIndex = '';
    // remove scrolling overrides we might have added
    try{
      menu.style.overflowY = '';
      menu.style.maxHeight = '';
      menu.style.WebkitOverflowScrolling = '';
      menu.style.overscrollBehavior = '';
    }catch(e){}
    menu.__portalMoved = false;
  }

  function portalForDropdownElement(dropdownEl){
    if (!dropdownEl) return null;
    var toggle = dropdownEl.querySelector('[data-bs-toggle="dropdown"], [data-mdb-toggle="dropdown"], .dropdown-toggle');
    var menu = dropdownEl.querySelector('.dropdown-menu');
    if (!menu) return null;
    moveMenuToBody(menu);
    positionMenu(toggle || dropdownEl, menu);
    // ensure the moved menu is scrollable and constrained to viewport
    try{
      menu.style.overflowY = 'auto';
      menu.style.maxHeight = '70vh';
      menu.style.WebkitOverflowScrolling = 'touch';
      menu.style.overscrollBehavior = 'contain';
    }catch(e){}

    menu.__portalOnMove = function(){ positionMenu(toggle || dropdownEl, menu); };
    window.addEventListener('scroll', menu.__portalOnMove, true);
    window.addEventListener('resize', menu.__portalOnMove);
    return menu;
  }

  // Generic toggle handler for non-Bootstrap dropdown implementations
  function onToggleClick(e){
    var t = e.target.closest('[data-mdb-toggle="dropdown"], [data-bs-toggle="dropdown"], .dropdown-toggle');
    if (!t) return;
    // find dropdown ancestor
    var dropdown = t.closest('.dropdown');
    if (!dropdown) return;
    var menu = dropdown.querySelector('.dropdown-menu');
    if (!menu) return;
    // toggle
    if (!menu.__portalMoved){
      portalForDropdownElement(dropdown);
      // stop propagation so document click handler doesn't immediately close it
      setTimeout(function(){},0);
    } else {
      restoreMenu(menu);
    }
  }

  // Click outside closes portaled menus (generic fallback)
  function onDocClick(e){
    // if click inside any moved menu or its toggle, do nothing
    var moved = document.querySelectorAll('.dropdown-menu');
    moved.forEach(function(menu){
      if (!menu.__portalMoved) return;
      var placeholder = menu.__portalPlaceholder;
      var toggle = null;
      if (placeholder && placeholder.parentNode){
        var parent = placeholder.parentNode;
        toggle = parent.querySelector('[data-bs-toggle="dropdown"], [data-mdb-toggle="dropdown"], .dropdown-toggle');
      }
      if (menu.contains(e.target) || (toggle && toggle.contains(e.target))) return;
      restoreMenu(menu);
    });
  }

  function onBootstrapShow(e){
    try{ portalForDropdownElement(e.target); }catch(err){console && console.error && console.error(err);} }
  function onBootstrapHide(e){
    try{ var menu = e.target.querySelector('.dropdown-menu'); restoreMenu(menu);}catch(err){console && console.error && console.error(err);} }

  if (typeof window !== 'undefined'){
    document.addEventListener('show.bs.dropdown', onBootstrapShow);
    document.addEventListener('hide.bs.dropdown', onBootstrapHide);
    document.addEventListener('click', onToggleClick);
    document.addEventListener('click', onDocClick);
  }
})();

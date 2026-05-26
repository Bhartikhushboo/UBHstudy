document.addEventListener('DOMContentLoaded', () => {
  
  // Tree Navigation in Sidebar
  const treeItems = document.querySelectorAll('.tree-item.has-children');
  
  treeItems.forEach(item => {
    item.addEventListener('click', (e) => {
      // Toggle active class on item
      item.classList.toggle('active');
      
      // Find the next sibling which should be the children container
      const children = item.nextElementSibling;
      if (children && children.classList.contains('tree-children')) {
        children.classList.toggle('open');
      }
      
      // Change icon (expand/collapse)
      const icon = item.querySelector('.icon');
      if (icon) {
        if (children.classList.contains('open')) {
          icon.innerHTML = '▼';
        } else {
          icon.innerHTML = '▶';
        }
      }
    });
  });

  // Print Functionality for Viewer
  const printBtn = document.getElementById('download-pdf-btn');
  if (printBtn) {
    printBtn.addEventListener('click', () => {
      window.print();
    });
  }

});

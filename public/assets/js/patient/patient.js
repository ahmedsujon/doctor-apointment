import {
  initNiceSelect,
  initPasswordToggles,
  initSearchShortcut,
  initTabs,
  toggleSidebarDashboard,
} from "../shared/utils.js";

// In another JavaScript file or within your app.js
$(document).ready(function () {
  //Sidebar toggle
  toggleSidebarDashboard();

  //Nice Select
  initNiceSelect();

  //Tab
  initTabs();

  //Password visiblity
  initPasswordToggles();
});

document.addEventListener("DOMContentLoaded", () => {
  //Search shortcut
  initSearchShortcut();

  //Lucide icons
  lucide.createIcons({
    icons: {
      ChevronLeft: lucide.ChevronLeft,
      ChevronRight: lucide.ChevronRight,
      ChevronDown: lucide.ChevronDown,
      X: lucide.X,
      Plus: lucide.Plus,
      CalendarPlus: lucide.CalendarPlus,
      Facebook: lucide.Facebook,
      Linkedin: lucide.Linkedin,
      Twitter: lucide.Twitter,
      Youtube: lucide.Youtube,
      Share2: lucide.Share2,
      Trash2: lucide.Trash2,
      User: lucide.User,
    },
  });
});

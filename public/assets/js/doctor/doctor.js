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
      Info: lucide.Info,
      ChevronLeft: lucide.ChevronLeft,
      ChevronRight: lucide.ChevronRight,
      ChevronDown: lucide.ChevronDown,
      X: lucide.X,
      Plus: lucide.Plus,
      Check: lucide.Check,
      Share2: lucide.Share2,
      CalendarClock: lucide.CalendarClock,
      Facebook: lucide.Facebook,
      Linkedin: lucide.Linkedin,
      Twitter: lucide.Twitter,
      Youtube: lucide.Youtube,
      Trash2: lucide.Trash2,
      UserRoundPen: lucide.UserRoundPen,
      Hospital: lucide.Hospital,
      Ellipsis: lucide.Ellipsis,
      User: lucide.User,
      Calendar: lucide.Calendar,
      CalendarPlus: lucide.CalendarPlus,
      UserCheck: lucide.UserCheck,
      Eye: lucide.Eye,
      EyeOff: lucide.EyeOff,
    },
  });
});

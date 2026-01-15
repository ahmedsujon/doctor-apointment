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
      Eye: lucide.Eye,
      EyeOff: lucide.EyeOff,
      ChevronLeft: lucide.ChevronLeft,
      ChevronRight: lucide.ChevronRight,
      ChevronDown: lucide.ChevronDown,
      UserCheck: lucide.UserCheck,
      X: lucide.X,
      Info: lucide.Info,
      Calendar: lucide.Calendar,
      CalendarPlus: lucide.CalendarPlus,
      Share2: lucide.Share2,
      CalendarClock: lucide.CalendarClock,
      Facebook: lucide.Facebook,
      Linkedin: lucide.Linkedin,
      Twitter: lucide.Twitter,
      Youtube: lucide.Youtube,
      ClockFading: lucide.ClockFading,
      Trash2: lucide.Trash2,
      User: lucide.User,
      UserRoundPen: lucide.UserRoundPen,
      BriefcaseBusiness: lucide.BriefcaseBusiness,
      BriefcaseMedical: lucide.BriefcaseMedical,
      Plus: lucide.Plus,
      FolderGit2: lucide.FolderGit2,
      UserRoundPlus: lucide.UserRoundPlus,
      UserRoundCog: lucide.UserRoundCog,
      History: lucide.History,
    },
  });
});

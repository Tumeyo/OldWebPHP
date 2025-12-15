import Image from "next/image";
import Link from "next/link";
import { FiGrid, FiUsers, FiFileText, FiShoppingCart, FiSettings, FiLogOut } from "react-icons/fi";

export default function Sidebar() {
  const menuItems = [
    { label: "Миний төслүүд", href: "/admin/dashboard/projects", icon: <FiGrid /> },
    { label: "Гишүүд", href: "/admin/dashboard/members", icon: <FiUsers /> },
    { label: "Тайлан", href: "/admin/dashboard/reports", icon: <FiFileText /> },
    { label: "Захиалга", href: "/admin/dashboard/orders", icon: <FiShoppingCart /> },
    { label: "Тохиргоо", href: "/admin/dashboard/settings", icon: <FiSettings /> },
  ];

  const projects = [
    "Smart Home Integration System",
    "Брэндийн Дүр Төрх Шинэчлэл",
    "AI-Powered Content Moderation Tool",
  ];

  return (
    <aside className="w-64 bg-[#2D3540] text-white h-screen flex flex-col">
      {/* Logo Section */}
      <div className="p-6 text-xl font-bold border-b border-gray-800 flex items-center gap-3">
        <div className="bg-gray-800 p-2 rounded-md">
          <Image
            src="/Group.svg"
            width={32}
            height={32}
            alt="Sidebar Logo"
            className="w-auto h-auto"
          />
        </div>
        TaskFlow
      </div>

      {/* Navigation */}
      <nav className="flex-1 overflow-y-auto">
        <ul className="mt-4 space-y-2">
          {menuItems.map((item, index) => (
            <li key={index}>
              <Link
                href={item.href}
                className="flex items-center gap-3 px-4 py-2 hover:bg-gray-800 rounded transition"
              >
                {item.icon}
                <span>{item.label}</span>
              </Link>
            </li>
          ))}
        </ul>

        {/* Your Projects Section */}
        <div className="mt-8 px-4">
          <h2 className="text-sm font-semibold text-gray-400">Таны төслүүд</h2>
          <ul className="mt-2 space-y-1">
            {projects.map((project, index) => (
              <li key={index} className="text-sm px-4 py-2 text-gray-300 hover:text-white hover:bg-gray-800 rounded transition">
                {project}
              </li>
            ))}
          </ul>
        </div>
      </nav>

      {/* Logout Button */}
      <div className="p-4 border-t border-gray-800">
        <Link
          href="/logout"
          className="flex items-center gap-3 px-4 py-2 text-sm text-gray-400 hover:bg-gray-800 hover:text-white rounded transition"
        >
          <FiLogOut />
          <span>Гарах</span>
        </Link>
      </div>
    </aside>
  );
}

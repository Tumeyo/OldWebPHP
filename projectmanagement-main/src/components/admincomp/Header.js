import Image from "next/image";
import Link from "next/link";
import { useState } from "react";
import { FiBell } from "react-icons/fi";

const Header = () => {
  const [isProfileDropdownOpen, setProfileDropdownOpen] = useState(false);
  const [isNotificationDropdownOpen, setNotificationDropdownOpen] =
    useState(false);

  const toggleProfileDropdown = () => {
    setProfileDropdownOpen(!isProfileDropdownOpen);
  };

  const toggleNotificationDropdown = () => {
    setNotificationDropdownOpen(!isNotificationDropdownOpen);
  };

  return (
    <div className="w-full bg-[#243B55] h-20 shadow-lg text-base text-white font-open-sans">
      <div className="flex items-center justify-between h-full px-8">
        {/* Left Side (Optional for Logo) */}
        <div></div>

        {/* Right Side (Notification and Profile) */}
        <div className="flex items-center gap-6 relative">
          {/* Notification Icon */}
          <div className="relative">
            <button
              className="text-white text-xl focus:outline-none"
              onClick={toggleNotificationDropdown}
            >
              <FiBell />
            </button>
            {/* Notification Badge */}
            <span className="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>

            {isNotificationDropdownOpen && (
              <div className="absolute right-0 mt-2 w-80 bg-white text-black rounded-lg shadow-lg p-4">
                {/* Notification Item */}
                <div className="space-y-4">
                  <div className="flex items-start gap-3">
                    <Image
                      src="/profile-pic.png" // Replace with a suitable avatar
                      width={40}
                      height={40}
                      className="rounded-full"
                      alt="Avatar"
                    />
                    <div>
                      <p className="font-bold">Солонго Эрдэнэбат</p>
                      <p className="text-gray-500">
                        Таны даалгавар дээр сэтгэгдэл бичлээ.
                      </p>
                      <span className="text-gray-400 text-xs">
                        1 цагийн өмнө
                      </span>
                    </div>
                  </div>

                  <div className="flex items-start gap-3">
                    <Image
                      src="/profile-pic.png"
                      width={40}
                      height={40}
                      className="rounded-full"
                      alt="Avatar"
                    />
                    <div>
                      <p className="font-bold">Солонго Эрдэнэбат</p>
                      <p className="text-gray-500">
                        Таны даалгавар дээр сэтгэгдэл бичлээ.
                      </p>
                      <span className="text-gray-400 text-xs">
                        6 цагийн өмнө
                      </span>
                    </div>
                  </div>

                  <div className="border-t pt-4">
                    <div className="flex items-start gap-3">
                      <span>⚠️</span>
                      <div>
                        <p className="font-bold">Төсөл 1</p>
                        <p className="text-gray-500">
                          Poster гаргах даалгаврын хугацаа дуусаж байна.
                        </p>
                        <span className="text-gray-400 text-xs">
                          1 өдрийн өмнө
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            )}
          </div>

          {/* Profile Section */}
          <div className="relative">
            <button
              className="flex items-center focus:outline-none"
              onClick={toggleProfileDropdown}
            >
              <Image
                src="/profile-pic.png" // Replace with the user's profile picture path
                width={40}
                height={40}
                className="rounded-full"
                alt="Profile Picture"
              />
            </button>

            {isProfileDropdownOpen && (
              <div className="absolute right-0 mt-2 w-64 bg-[#2D4A63] rounded-lg shadow-lg p-4 text-sm">
                <div className="flex items-center gap-3 mb-4">
                  <Image
                    src="/profile-pic.png" // Replace with the user's profile picture path
                    width={48}
                    height={48}
                    className="rounded-full"
                    alt="Profile Picture"
                  />
                  <div>
                    <p className="font-bold">Уртнасан.А</p>
                    <p className="text-gray-400">kyok309@gmail.com</p>
                  </div>
                </div>
                <div className="space-y-2">
                  <div className="flex items-center gap-2">
                    <span>⚠️</span>
                    <p>Ашиглалтын эрх: Нээлттэй</p>
                  </div>
                  <div className="flex items-center gap-2">
                    <span>📅</span>
                    <p>Эрх дуусах хугацаа: 2024.11.10</p>
                  </div>
                  <div className="flex items-center gap-2">
                    <span>📋</span>
                    <p>Үлдсэн хоногууд: 14</p>
                  </div>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Header;

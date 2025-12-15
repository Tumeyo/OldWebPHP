import React from 'react';

const Footer = () => {
    return (
        <div className="w-full justify-between items-center rounded-b-none border-black border-[1px] border-solid box-border h-fit flex flex-row  py-2.5 px-16 bg-gray-100 text-gray font-open-sans">
            {/* Text Section */}
            <div className="items-center mb-4 text-center text-black">
                Мэдээллийн систeмийн хөгжүүлэлт 2024 он
            </div>
            {/* Navigation Links Section */}
            <div className="flex justify-center gap-10 text-black">
                <div className="cursor-pointer hover:text-gray-600">Бидний тухай</div>
                <div className="cursor-pointer hover:text-gray-600">Онцлог</div>
                <div className="cursor-pointer hover:text-gray-600">Үнийн санал</div>
                <div className="cursor-pointer hover:text-gray-600">Холбоо барих</div>
            </div>
        </div>
    );
};

export default Footer;

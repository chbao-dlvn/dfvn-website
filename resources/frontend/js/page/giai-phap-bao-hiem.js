// core version + navigation, pagination modules:
import Swiper, { Navigation, Pagination } from 'swiper';
// import Swiper and modules styles
import 'swiper/css';
import "swiper/css/grid";
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import { renderProductPackageSlider } from './partials/product-package-slider.js';

//renderProductPackageSlider(Swiper, Pagination, ".tich-luy-tai-san", ".swiper-pagination-tich-luy-tai-san");

renderProductPackageSlider(Swiper, Pagination, ".an-toan-tai-chinh", ".swiper-pagination-an-toan-tai-chinh");
renderProductPackageSlider(Swiper, Pagination, ".bao-ve-cham-soc-suc-khoe", ".swiper-pagination-bao-ve-cham-soc-suc-khoe");
renderProductPackageSlider(Swiper, Pagination, ".phuc-loi-nhan-vien-doanh-nghiep", ".swiper-pagination-phuc-loi-nhan-vien-doanh-nghiep");

<?php

use Illuminate\Support\Facades\Facade;

return [
    'admin' => [
        [
            'label' => 'QUẢN LÝ NGƯỜI DÙNG',
            'liClass' => 'sidebar-title',
            'permission' => 'user-list',
        ],
        [
            'label' => 'Quản lý Người dùng',
            'class' => 'sidebar-link',
            'permission' => 'user-list',
            'extended' => [
                'before' => '<i class="bi bi-person-circle"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.users.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'user-create',
                    'route' => 'admin.users.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý Quyền',
            'class' => 'sidebar-link',
            'permission' => 'permission-list',
            'extended' => [
                'before' => '<i class="bi bi-person-lines-fill"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.permissions.index'
                ],
                //                [
                //                    'label' => 'Thêm',
                //                    'liClass' => 'submenu-item',
                //                    'permission' => 'permission-create',
                //                    'route' => 'admin.permissions.create'
                //                ]
            ]
        ],
        [
            'label' => 'Quản lý Vai trò',
            'class' => 'sidebar-link',
            'permission' => 'role-list',
            'extended' => [
                'before' => '<i class="bi bi-person-lines-fill"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.roles.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'role-create',
                    'route' => 'admin.roles.create'
                ]
            ]
        ],
        // [
        //     'label' => 'ỨNG DỤNG',
        //     'liClass' => 'sidebar-title',

        // ],
        // [
        //     'label' => 'Hình ảnh/tệp',
        //     'liClass' => 'sidebar-item',
        //     'aclass' => 'sidebar-link',
        //     'extended' => [
        //         'before' => '<i class="bi bi-image"></i> ',
        //     ],
        //     'route' => 'admin.media'
        // ],
        // [
        //     'label' => 'TÌM KIẾM',
        //     'liClass' => 'sidebar-title',
        //     'permission' => 'search-list',
        // ],
        // [
        //     'label' => 'Lịch sử Tìm kiếm',
        //     'class' => 'sidebar-link',
        //     'permission' => 'search-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-search"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.search.index'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Từ khóa Gợi ý',
        //     'class' => 'sidebar-link',
        //     'permission' => 'search-suggest-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-search-heart"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.search-suggest.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'search-suggest-create',
        //             'route' => 'admin.search-suggest.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Từ khóa Quan tâm',
        //     'class' => 'sidebar-link',
        //     'permission' => 'search-recommend-edit',
        //     'extended' => [
        //         'before' => '<i class="bi bi-search"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Cấu hình',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.setting.search'
        //         ]
        //     ]
        // ],
        //[
        //    'label' => 'TUYỂN DỤNG',
        //    'liClass' => 'sidebar-title',
        //    'permission' => 'form-career-list',
        //],
        //[
        //    'label' => 'Quản lý CV',
        //    'liClass' => 'sidebar-item',
        //    'aclass' => 'sidebar-link',
        //    'permission' => 'form-career-list',
        //    'extended' => [
        //        'before' => '<i class="bi bi-filetype-doc"></i>',
        //    ],
        //    'route' => 'admin.form-career.index'
        //],
        // [
        //     'label' => 'Quản lý Tuyển dụng',
        //     'class' => 'sidebar-link',
        //     'permission' => 'career-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-filetype-doc"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.career.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'career-create',
        //             'route' => 'admin.career.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý Thuộc tính',
        //     'class' => 'sidebar-link',
        //     'permission' => 'options-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.options.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'pages-create',
        //             'route' => 'admin.options.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý Tin tức Tuyển dụng',
        //     'class' => 'sidebar-link',
        //     'permission' => 'news-career-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-grid-3x3-gap"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.news-career.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'news-career-create',
        //             'route' => 'admin.news-career.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'CÁC LOẠI QUỸ',
        //     'liClass' => 'sidebar-title',
        //     'permission' => 'quy-list',
        // ],
        // [
        //     'label' => 'Quản lý Quỹ',
        //     'class' => 'sidebar-link',
        //     'permission' => 'quy-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-journal-medical"></i>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.quy.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'quy-create',
        //             'route' => 'admin.quy.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Dữ liệu Quỹ',
        //     'class' => 'sidebar-link',
        //     'permission' => 'quy-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-journal-medical"></i>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.quy-value.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'quy-create',
        //             'route' => 'admin.quy-value.create'
        //         ]
        //     ]
        // ],
        [
            'label' => 'KHÁCH HÀNG',
            'liClass' => 'sidebar-title',
            'permission' => 'contact-us-list',
        ],
        [
            'label' => 'Khách hàng liên hệ',
            'liClass' => 'sidebar-item',
            'aclass' => 'sidebar-link',
            'permission' => 'contact-us-list',
            'extended' => [
                'before' => '<i class="bi bi-file-earmark-text"></i>',
            ],
            'route' => 'admin.contact-us.index'
        ],
        //[
        //    'label' => 'Khách hàng Liên hệ',
        //    'liClass' => 'sidebar-item',
        //    'aclass' => 'sidebar-link',
        //    'permission' => 'contact-list',
        //    'extended' => [
        //        'before' => '<i class="bi bi-file-earmark-text"></i>',
        //    ],
        //    'route' => 'admin.contact.index'
        //],
        //[
        //    'label' => 'Khách hàng Tiềm năng',
        //    'liClass' => 'sidebar-item',
        //    'aclass' => 'sidebar-link',
        //    'permission' => 'contact-potential',
        //    'extended' => [
        //        'before' => '<i class="bi bi-file-earmark-text"></i>',
        //    ],
        //    'route' => 'admin.contact-potential.index'
        //],
        // [
        //     'label' => 'Khách hàng Tính phí',
        //     'liClass' => 'sidebar-item',
        //     'aclass' => 'sidebar-link',
        //     'permission' => 'lead-calculate-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-file-earmark-text"></i>',
        //     ],
        //     'route' => 'admin.lead-calculate.index'
        // ],
        // [
        //     'label' => 'Khách hàng Tính phí AD',
        //     'liClass' => 'sidebar-item',
        //     'aclass' => 'sidebar-link',
        //     'permission' => 'lead-calculate-list-ad',
        //     'extended' => [
        //         'before' => '<i class="bi bi-file-earmark-text"></i>',
        //     ],
        //     'route' => 'admin.lead-calculate-ad.index'
        // ],
        [
            'label' => 'QUẢN LÝ',
            'liClass' => 'sidebar-title',

        ],
        [
            'label' => 'Quản lý Trang tĩnh',
            'class' => 'sidebar-link',
            'permission' => 'pages-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.pages.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'pages-create',
                    'route' => 'admin.pages.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý công bố thông tin',
            'class' => 'sidebar-link',
            'permission' => 'information-disclosure-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.information-disclosure.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'information-disclosure-create',
                    'route' => 'admin.information-disclosure.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý Tin Tức',
            'class' => 'sidebar-link',
            'permission' => 'dfvn-news-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.dfvn-news.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'dfvn-news-create',
                    'route' => 'admin.dfvn-news.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý báo cáo quỹ',
            'class' => 'sidebar-link',
            'permission' => 'fund-reports-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.fund-reports.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'fund-reports-create',
                    'route' => 'admin.fund-reports.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý Tài liệu quỹ',
            'class' => 'sidebar-link',
            'permission' => 'fund-document-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.fund-document.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'fund-document-create',
                    'route' => 'admin.fund-document.create'
                ]
            ]
        ],
        [
            'label' => 'Quản lý Biểu mẫu',
            'class' => 'sidebar-link',
            'permission' => 'form-literature-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.form-literature.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'form-literature-create',
                    'route' => 'admin.form-literature.create'
                ]
            ]
        ],
        // [
        //     'label' => 'Quản lý Tin tức',
        //     'class' => 'sidebar-link',
        //     'permission' => 'news-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'news-list',
        //             'route' => 'admin.news.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'news-create',
        //             'route' => 'admin.news.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý Sản phẩm',
        //     'class' => 'sidebar-link',
        //     'permission' => 'products-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'products-list',
        //             'route' => 'admin.products.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'products-create',
        //             'route' => 'admin.products.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý Báo cáo',
        //     'class' => 'sidebar-link',
        //     'permission' => 'report-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.report.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'report-create',
        //             'route' => 'admin.report.create'
        //         ]
        //     ]
        // ],
        [
            'label' => 'Quản lý Danh mục',
            'class' => 'sidebar-link',
            'permission' => 'category-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.category.index'
                ],
                [
                    'label' => 'Thêm',
                    'liClass' => 'submenu-item',
                    'permission' => 'category-create',
                    'route' => 'admin.category.create'
                ]
            ]
        ],
        // [
        //     'label' => 'Quản lý Thẻ',
        //     'class' => 'sidebar-link',
        //     'permission' => 'tag-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.tag.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'tag-create',
        //             'route' => 'admin.tag.create'
        //         ]
        //     ]
        // ],
        //        [
        //            'label' => 'Quản lý bố cục',
        //            'class' => 'sidebar-link',
        //            'permission' => 'layout-list',
        //            'extended' => [
        //                'before' => '<i class="bi bi-justify-left"></i>',
        //                //                        'after' => ' <span class="fa arrow"></span>',
        //            ],
        //            'pages' => [
        //                [
        //                    'label' => 'Danh sách',
        //                    'liClass' => 'submenu-item',
        //                    'route' => 'admin.layout.index'
        //                ],
        //                [
        //                    'label' => 'Thêm',
        //                    'liClass' => 'submenu-item',
        //                    'permission' => 'layout-create',
        //                    'route' => 'admin.layout.create'
        //                ]
        //            ]
        //        ],
        // [
        //     'label' => 'Quản lý Banners',
        //     'class' => 'sidebar-link',
        //     'permission' => 'banner-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.banner.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'banner-create',
        //             'route' => 'admin.banner.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý Khu vực',
        //     'class' => 'sidebar-link',
        //     'permission' => 'province-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.province.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'province-create',
        //             'route' => 'admin.province.create'
        //         ]
        //     ]
        // ],
        [
             'label' => 'Quản lý Slide',
             'class' => 'sidebar-link',
             'permission' => 'slide-list',
             'extended' => [
                 'before' => '<i class="bi bi-justify-left"></i>',
             ],
             'pages' => [
                 [
                     'label' => 'Danh sách',
                     'liClass' => 'submenu-item',
                     'route' => 'admin.slide.index'
                 ],
                 [
                     'label' => 'Thêm',
                     'liClass' => 'submenu-item',
                     'permission' => 'slide-create',
                     'route' => 'admin.slide.create'
                 ]
             ]
        ],
        // [
        //     'label' => 'CS Public',
        //     'class' => 'sidebar-link',
        //     'permission' => 'agent-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.agent.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'agent-create',
        //             'route' => 'admin.agent.create'
        //         ]
        //     ]
        // ],
        // [
        //     'label' => 'Quản lý AD',
        //     'class' => 'sidebar-link',
        //     'permission' => 'leads-list',
        //     'extended' => [
        //         'before' => '<i class="bi bi-justify-left"></i>',
        //         //                        'after' => ' <span class="fa arrow"></span>',
        //     ],
        //     'pages' => [
        //         [
        //             'label' => 'Danh sách',
        //             'liClass' => 'submenu-item',
        //             'route' => 'admin.leads.index'
        //         ],
        //         [
        //             'label' => 'Thêm',
        //             'liClass' => 'submenu-item',
        //             'permission' => 'leads-create',
        //             'route' => 'admin.leads.create'
        //         ],
        //     ]
        // ],
        [
            'label' => 'Quản lý Cài đặt',
            'class' => 'sidebar-link',
            'permission' => 'setting-list',
            'extended' => [
                'before' => '<i class="bi bi-justify-left"></i>',
                //                        'after' => ' <span class="fa arrow"></span>',
            ],
            'pages' => [
                [
                    'label' => 'Danh sách',
                    'liClass' => 'submenu-item',
                    'route' => 'admin.setting.index'
                ],
                //                [
                //                    'label' => 'Thêm',
                //                    'liClass' => 'submenu-item',
                //                    'permission' => 'setting-create',
                //                    'route' => 'admin.setting.create'
                //                ],
                //[
                //    'label' => 'Global',
                //    'liClass' => 'submenu-item',
                //    'permission' => 'setting-list',
                //    'route' => 'admin.setting.global'
                //]
            ]
        ],

        [
            'label' => 'Xóa Cached',
            'liClass' => 'sidebar-item',
            'aclass' => 'sidebar-link',
            'permission' => 'user-edit',
            'extended' => [
                'before' => '<i class="bi bi-bug-fill"></i> ',
            ],
            'route' => 'admin.clear'
        ],
    ]
];

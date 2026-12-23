<?php

use App\Models\PagesDetail;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Spatie\Crawler\Crawler;
use Spatie\Sitemap\SitemapGenerator;
use Spatie\Sitemap\Tags\Url;
use Carbon\Carbon;


Route::middleware(['languageMiddleware'])->group(function () {
    Route::prefix('{lang}')->where(['lang' => 'en|vi'])->group(function () {
        Route::get('/search-results', [App\Http\Controllers\Frontend\HomeController::class, 'searchResults'])->name('searchResultsLang');
        Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('homeLang');
        Route::get('/404', [App\Http\Controllers\Frontend\HomeController::class, 'notFound'])->name('notFoundLang');

        Route::prefix('who-we-are')->group(function () {
            Route::get('/about-us', [App\Http\Controllers\Frontend\HomeController::class, 'aboutUs'])->name('aboutUsLang');
            Route::get('/about-us/{name}', [App\Http\Controllers\Frontend\HomeController::class, 'aboutUsMore'])->name('aboutUsMoreLang');
            Route::get('/our-value', [App\Http\Controllers\Frontend\HomeController::class, 'ourValue'])->name('ourValueLang');
            Route::get('/our-people-and-leadership', [App\Http\Controllers\Frontend\HomeController::class, 'ourPeopleAndLeadership'])->name('ourPeopleAndLeadershipLang');
            Route::prefix('our-people-and-leadership')->group(function () {
                Route::get('/executive-officers', [App\Http\Controllers\Frontend\HomeController::class, 'executiveOfficers'])->name('executiveOfficersLang');
            });
            Route::get('/careers', [App\Http\Controllers\Frontend\HomeController::class, 'careers'])->name('careersLang');
            Route::get('/careers/teamwork', [App\Http\Controllers\Frontend\HomeController::class, 'teamwork'])->name('teamworkLang');
            Route::get('/careers/personal-development', [App\Http\Controllers\Frontend\HomeController::class, 'personalDevelopment'])->name('personalDevelopmentLang');
            Route::get('/careers/good-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'goodBenefits'])->name('goodBenefitsLang');

            Route::get('/contact-us', [App\Http\Controllers\Frontend\ContactUsController::class, 'index'])->name('contactUsLang');
        });

        Route::prefix('investment-solutions')->group(function () {
            Route::prefix('fund-management')->group(function () {
                Route::prefix('dfvn-caf')->group(function () {
                    Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnCafOverview'])->name('overviewCAFLang');
                    Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceCAFLang')->defaults('fund', 'dfvn-caf');
                    Route::prefix('investor-guide')->group(function () {
                        Route::get('/normal-investment', [App\Http\Controllers\Frontend\HomeController::class, 'normalInvestmentCAF'])->name('normalInvestmentCAFLang');
                        Route::get('/trading-guide', [App\Http\Controllers\Frontend\HomeController::class, 'tradingGuideCAF'])->name('tradingGuideCAFLang');
                    });
                    Route::get('/sip-scheme', [App\Http\Controllers\Frontend\HomeController::class, 'sipSchemeCAF'])->name('sipSchemeCAFLang');
                    Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsCAF'])->name('fundDocumentsCAFLang')->defaults('fund', 'dfvn-caf');
                    Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsCAFLang')->defaults('fund', 'dfvn-caf');
                });

                Route::prefix('dfvn-fix')->group(function () {
                    Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnFixOverview'])->name('overviewFIXLang');
                    Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceFIXLang')->defaults('fund', 'dfvn-fix');
                    Route::prefix('investor-guide')->group(function () {
                        Route::get('/normal-investment', [App\Http\Controllers\Frontend\HomeController::class, 'normalInvestmentFIX'])->name('normalInvestmentFIXLang');
                        Route::get('/trading-guide', [App\Http\Controllers\Frontend\HomeController::class, 'tradingGuideFIX'])->name('tradingGuideFIXLang');
                    });
                    Route::get('/sip-scheme', [App\Http\Controllers\Frontend\HomeController::class, 'sipSchemeFIX'])->name('sipSchemeFIXLang');
                    Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsFIX'])->name('fundDocumentsFIXLang')->defaults('fund', 'dfvn-fix');
                    Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsFIXLang')->defaults('fund', 'dfvn-fix');
                });

                Route::prefix('dfvn-emf')->group(function () {
                    Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnEMFOverview'])->name('overviewEMFLang');
                    Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceEMFLang')->defaults('fund', 'dfvn-emf');
                    Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsEMF'])->name('fundDocumentsEMFLang')->defaults('fund', 'dfvn-emf');
                    Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsEMFLang')->defaults('fund', 'dfvn-emf');
                });
            });

            Route::prefix('/managed-accounts')->group(function () {
                Route::get('/at-a-glance', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsAtAGlance'])->name('managedAccountsAtAGlanceLang');
                Route::get('/why-you-need-it', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsWhyYouNeedIt'])->name('managedAccountsWhyYouNeedItLang');
                Route::get('/features-and-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsFeaturesBenefits'])->name('managedAccountsFeaturesBenefitsLang');
                Route::get('/fund-performance', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsFundPerformance'])->name('managedAccountsFundPerformanceLang');
                Route::get('/how-to-apply', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsHowToApply'])->name('managedAccountsHowToApplyLang');
            });

            Route::prefix('/investment-consulting')->group(function () {
                Route::get('/at-a-glance', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingAtAGlance'])->name('investmentConsultingAtAGlanceLang');
                Route::get('/why-you-need-it', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingWhyYouNeedIt'])->name('investmentConsultingWhyYouNeedItLang');
                Route::get('/features-and-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingFeaturesAndBenefits'])->name('investmentConsultingFeaturesAndBenefitsLang');
                Route::get('/performance', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingPerformance'])->name('investmentConsultingPerformanceLang');
                Route::get('/how-to-apply', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingHowToApply'])->name('investmentConsultingHowToApplyLang');
            });
        });

        Route::prefix('learning-to-invest')->group(function () {
            Route::get('/open-ended-fund-basics', [App\Http\Controllers\Frontend\HomeController::class, 'knowledgeOpenEndFunds'])->name('knowledgeOpenEndFundsLang');
            Route::get('/open-ended-fund-basics/{learningDetails}', [App\Http\Controllers\Frontend\HomeController::class, 'learningDetails'])->name('learningDetailsLang');
            Route::get('/financial-basics', [App\Http\Controllers\Frontend\HomeController::class, 'financialBasics'])->name('financialBasicsLang');
            Route::get('/financial-basics/{financialBasicsDetails}', [App\Http\Controllers\Frontend\HomeController::class, 'financialBasicsDetails'])->name('learningDetailsLang');
            Route::get('/tools-of-calculator', [App\Http\Controllers\Frontend\HomeController::class, 'toolsOfCalculator'])->name('toolsOfCalculatorLang');
            Route::prefix('tools-and-calculators')->group(function () {
                Route::get('/family-budget', [App\Http\Controllers\Frontend\HomeController::class, 'familyBudget'])->name('familyBudgetLang');
                Route::get('/financial-strength', [App\Http\Controllers\Frontend\HomeController::class, 'financialStrength'])->name('financialStrengthLang');
                Route::get('/investment-value', [App\Http\Controllers\Frontend\HomeController::class, 'investmentValue'])->name('investmentValueLang');
                Route::get('/saving-goals', [App\Http\Controllers\Frontend\HomeController::class, 'savingGoals'])->name('savingGoalsLang');
                Route::get('/risk-assessment', [App\Http\Controllers\Frontend\HomeController::class, 'riskAssessment'])->name('riskAssessmentLang');
                Route::get('/open-ended-fund-interest-calculator', [App\Http\Controllers\Frontend\HomeController::class, 'openEndedFundInterestCalculator'])->name('openEndedFundInterestCalculatorLang');
            });
            Route::get('/glossary-of-terms', [App\Http\Controllers\Frontend\HomeController::class, 'glossaryOfTerms'])->name('glossaryOfTermsLang');
        });

        Route::prefix('investor-relations')->group(function () {
            Route::prefix('information-disclosure')->group(function () {
                Route::get('/{catInfo}', [App\Http\Controllers\Frontend\HomeController::class, 'informationDisclosureDFVN'])->name('informationDisclosureDFVNLang');
                Route::get('/detail/{id}', [App\Http\Controllers\Frontend\HomeController::class, 'informationDisclosureDFVNDetail'])->name('informationDisclosureDFVNDetailLang');
            });
            Route::get('/investment-consulting', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsulting'])->name('investmentConsultingLang');
            Route::post('/investment-consulting', [App\Http\Controllers\Frontend\ContactUsController::class, 'addContactUs'])->name('addContactUsInvestmentConsultingLang');
            Route::get('/news', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'index'])->name('investorRelationsNewsLang');
            Route::get('/trading-schedule', [App\Http\Controllers\Frontend\HomeController::class, 'tradingSchedule'])->name('tradingScheduleLang');
            Route::get('/frequent-asked-questions', [App\Http\Controllers\Frontend\HomeController::class, 'frequentAskedQuestions'])->name('frequentAskedQuestionsLang');
        });

        Route::get('/form-literature', [App\Http\Controllers\Frontend\HomeController::class, 'formLiterature'])->name('formLiteratureLang');
        Route::get('/node/{nodeId}', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'detail'])->name('investorRelationsNewsDetailLang');
        Route::get('/terms-of-use', [App\Http\Controllers\Frontend\HomeController::class, 'termsOfUse'])->name('termsOfUseLang');
        Route::get('/disclaimers', [App\Http\Controllers\Frontend\HomeController::class, 'disclaimers'])->name('disclaimersLang');
        Route::get('/sitemap', [App\Http\Controllers\Frontend\HomeController::class, 'sitemap'])->name('sitemapLang');
        Route::get('/aggregator/sources/{id}', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'rssNews'])->name('rssNewsLang');
    });

    Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

    Route::prefix('who-we-are')->group(function () {
        Route::get('/about-us', [App\Http\Controllers\Frontend\HomeController::class, 'aboutUs'])->name('aboutUs')->defaults('lang', '');
        Route::get('/about-us/{name}', [App\Http\Controllers\Frontend\HomeController::class, 'aboutUsMore'])->name('aboutUsMore')->defaults('lang', '');
        Route::get('/our-value', [App\Http\Controllers\Frontend\HomeController::class, 'ourValue'])->name('ourValue')->defaults('lang', '');
        Route::get('/our-people-and-leadership', [App\Http\Controllers\Frontend\HomeController::class, 'ourPeopleAndLeadership'])->name('ourPeopleAndLeadership')->defaults('lang', '');
        Route::prefix('our-people-and-leadership')->group(function () {
            Route::get('/executive-officers', [App\Http\Controllers\Frontend\HomeController::class, 'executiveOfficers'])->name('executiveOfficers')->defaults('lang', '');
        });
        Route::get('/careers', [App\Http\Controllers\Frontend\HomeController::class, 'careers'])->name('careers')->defaults('lang', '');
        Route::get('/careers/teamwork', [App\Http\Controllers\Frontend\HomeController::class, 'teamwork'])->name('teamwork')->defaults('lang', '');
        Route::get('/careers/personal-development', [App\Http\Controllers\Frontend\HomeController::class, 'personalDevelopment'])->name('personalDevelopment')->defaults('lang', '');
        Route::get('/careers/good-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'goodBenefits'])->name('goodBenefits')->defaults('lang', '');
        Route::get('/contact-us', [App\Http\Controllers\Frontend\ContactUsController::class, 'index'])->name('contactUs')->defaults('lang', '');
        Route::post('/contact-us', [App\Http\Controllers\Frontend\ContactUsController::class, 'addContactUs'])->name('addContactUs');
    });

    Route::prefix('investment-solutions')->group(function () {
        Route::prefix('fund-management')->group(function () {
            Route::prefix('dfvn-caf')->group(function () {
                Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnCafOverview'])->name('dfvnCafOverview')->defaults('lang', '');
                Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceCAF')->defaults('lang', '')->defaults('fund', 'dfvn-caf');
                Route::prefix('investor-guide')->group(function () {
                    Route::get('/normal-investment', [App\Http\Controllers\Frontend\HomeController::class, 'normalInvestmentCAF'])->name('normalInvestmentCAF')->defaults('lang', '');
                    Route::get('/trading-guide', [App\Http\Controllers\Frontend\HomeController::class, 'tradingGuideCAF'])->name('tradingGuideCAF')->defaults('lang', '');
                });
                Route::get('/sip-scheme', [App\Http\Controllers\Frontend\HomeController::class, 'sipSchemeCAF'])->name('sipSchemeCAF')->defaults('lang', '');
                Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsCAF'])->name('fundDocumentsCAF')->defaults('lang', '')->defaults('fund', 'dfvn-caf');
                Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsCAF')->defaults('lang', '')->defaults('fund', 'dfvn-caf');
            });

            Route::prefix('dfvn-fix')->group(function () {
                Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnFixOverview'])->name('dfvnFixOverview')->defaults('lang', '');
                Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceFIX')->defaults('lang', '')->defaults('fund', 'dfvn-fix');
                Route::prefix('investor-guide')->group(function () {
                    Route::get('/normal-investment', [App\Http\Controllers\Frontend\HomeController::class, 'normalInvestmentFIX'])->name('normalInvestmentFIX')->defaults('lang', '');
                    Route::get('/trading-guide', [App\Http\Controllers\Frontend\HomeController::class, 'tradingGuideFIX'])->name('tradingGuideFIX')->defaults('lang', '');
                });
                Route::get('/sip-scheme', [App\Http\Controllers\Frontend\HomeController::class, 'sipSchemeFIX'])->name('sipSchemeFIX')->defaults('lang', '');
                Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsFIX'])->name('fundDocumentsFIX')->defaults('lang', '')->defaults('fund', 'dfvn-fix');
                Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsFIX')->defaults('lang', '')->defaults('fund', 'dfvn-fix');
            });

            Route::prefix('dfvn-emf')->group(function () {
                Route::get('/overview', [App\Http\Controllers\Frontend\HomeController::class, 'dfvnEMFOverview'])->name('dfvnEMFOverview')->defaults('lang', '');
                Route::get('/fund-performance', [App\Http\Controllers\Frontend\FundPerformanceController::class, 'index'])->name('fundPerformanceEMF')->defaults('lang', '')->defaults('fund', 'dfvn-emf');
                Route::get('/fund-documents', [App\Http\Controllers\Frontend\HomeController::class, 'fundDocumentsEMF'])->name('fundDocumentsEMF')->defaults('lang', '')->defaults('fund', 'dfvn-emf');
                Route::get('/fund-reports', [App\Http\Controllers\Frontend\FundReportsController::class, 'index'])->name('fundReportsEMF')->defaults('lang', '')->defaults('fund', 'dfvn-emf');
            });
        });

        Route::prefix('/managed-accounts')->group(function () {
            Route::get('/at-a-glance', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsAtAGlance'])->name('managedAccountsAtAGlance')->defaults('lang', '');
            Route::get('/why-you-need-it', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsWhyYouNeedIt'])->name('managedAccountsWhyYouNeedIt')->defaults('lang', '');
            Route::get('/features-and-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsFeaturesBenefits'])->name('managedAccountsFeaturesBenefits')->defaults('lang', '');
            Route::get('/fund-performance', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsFundPerformance'])->name('managedAccountsFundPerformance')->defaults('lang', '');
            Route::get('/how-to-apply', [App\Http\Controllers\Frontend\HomeController::class, 'managedAccountsHowToApply'])->name('managedAccountsHowToApply')->defaults('lang', '');
        });

        Route::prefix('/investment-consulting')->group(function () {
            Route::get('/at-a-glance', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingAtAGlance'])->name('investmentConsultingAtAGlance')->defaults('lang', '');
            Route::get('/why-you-need-it', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingWhyYouNeedIt'])->name('investmentConsultingWhyYouNeedIt')->defaults('lang', '');
            Route::get('/features-and-benefits', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingFeaturesAndBenefits'])->name('investmentConsultingFeaturesAndBenefits')->defaults('lang', '');
            Route::get('/performance', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingPerformance'])->name('investmentConsultingPerformance')->defaults('lang', '');
            Route::get('/how-to-apply', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsultingHowToApply'])->name('investmentConsultingHowToApply')->defaults('lang', '');
        });
    });

    Route::prefix('learning-to-invest')->group(function () {
        Route::get('/tools-of-calculator', [App\Http\Controllers\Frontend\HomeController::class, 'toolsOfCalculator'])->name('toolsOfCalculator')->defaults('lang', '');
        Route::prefix('tools-and-calculators')->group(function () {
            Route::get('/family-budget', [App\Http\Controllers\Frontend\HomeController::class, 'familyBudget'])->name('familyBudget')->defaults('lang', '');
            Route::get('/financial-strength', [App\Http\Controllers\Frontend\HomeController::class, 'financialStrength'])->name('financialStrength')->defaults('lang', '');
            Route::get('/investment-value', [App\Http\Controllers\Frontend\HomeController::class, 'investmentValue'])->name('investmentValue')->defaults('lang', '');
            Route::get('/saving-goals', [App\Http\Controllers\Frontend\HomeController::class, 'savingGoals'])->name('savingGoals')->defaults('lang', '');
            Route::get('/risk-assessment', [App\Http\Controllers\Frontend\HomeController::class, 'riskAssessment'])->name('riskAssessment')->defaults('lang', '');
            Route::get('/open-ended-fund-interest-calculator', [App\Http\Controllers\Frontend\HomeController::class, 'openEndedFundInterestCalculator'])->name('openEndedFundInterestCalculator')->defaults('lang', '');
        });
        Route::get('/open-ended-fund-basics/{learningDetails}', [App\Http\Controllers\Frontend\HomeController::class, 'learningDetails'])->name('learningDetails')->defaults('lang', '');
        Route::get('/open-ended-fund-basics', [App\Http\Controllers\Frontend\HomeController::class, 'knowledgeOpenEndFunds'])->name('knowledgeOpenEndFunds')->defaults('lang', '');
        Route::get('/glossary-of-terms', [App\Http\Controllers\Frontend\HomeController::class, 'glossaryOfTerms'])->name('glossaryOfTerms')->defaults('lang', '');
        Route::get('/financial-basics', [App\Http\Controllers\Frontend\HomeController::class, 'financialBasics'])->name('financialBasics')->defaults('lang', '');
        Route::get('/financial-basics/{financialBasicsDetails}', [App\Http\Controllers\Frontend\HomeController::class, 'financialBasicsDetails'])->name('learningDetails')->defaults('lang', '');
    });

    Route::prefix('investor-relations')->group(function () {
        Route::prefix('information-disclosure')->group(function () {
            Route::get('/{catInfo}', [App\Http\Controllers\Frontend\HomeController::class, 'informationDisclosureDFVN'])->name('informationDisclosureDFVN')->defaults('lang', '');
            Route::get('/detail/{id}', [App\Http\Controllers\Frontend\HomeController::class, 'informationDisclosureDFVNDetail'])->name('informationDisclosureDFVNDetail')->defaults('lang', '');
        });
        Route::get('/investment-consulting', [App\Http\Controllers\Frontend\HomeController::class, 'investmentConsulting'])->name('investmentConsulting')->defaults('lang', '');
        Route::post('/investment-consulting', [App\Http\Controllers\Frontend\ContactUsController::class, 'addContactUs'])->name('addContactUsInvestmentConsulting')->defaults('lang', '');

        Route::get('/trading-schedule', [App\Http\Controllers\Frontend\HomeController::class, 'tradingSchedule'])->name('tradingSchedule')->defaults('lang', '');
        Route::get('/frequent-asked-questions', [App\Http\Controllers\Frontend\HomeController::class, 'frequentAskedQuestions'])->name('frequentAskedQuestions')->defaults('lang', '');
        Route::get('/news', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'index'])->name('investorRelationsNews')->defaults('lang', '');
    });

    Route::get('/form-literature', [App\Http\Controllers\Frontend\HomeController::class, 'formLiterature'])->name('formLiterature')->defaults('lang', '');
    Route::get('/node/{nodeId}', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'detail'])->name('investorRelationsNewsDetail')->defaults('lang', '');
    Route::get('/terms-of-use', [App\Http\Controllers\Frontend\HomeController::class, 'termsOfUse'])->name('termsOfUse')->defaults('lang', '');
    Route::get('/disclaimers', [App\Http\Controllers\Frontend\HomeController::class, 'disclaimers'])->name('disclaimers')->defaults('lang', '');
    Route::get('/sitemap', [App\Http\Controllers\Frontend\HomeController::class, 'sitemap'])->name('sitemap')->defaults('lang', '');
    Route::get('/aggregator/sources/{id}', [App\Http\Controllers\Frontend\InvestorRelationsNewsController::class, 'rssNews'])->name('rssNewsLang');
});

Route::get('/404', [App\Http\Controllers\Frontend\HomeController::class, 'notFound'])->name('notFound')->defaults('lang', '');
Route::get('/search-results', [App\Http\Controllers\Frontend\HomeController::class, 'searchResults'])->name('searchResults')->defaults('lang', '');
Route::get('/test', [App\Http\Controllers\Frontend\TestController::class, 'indexAction'])->middleware(['doNotCacheResponse', 'clearCache'])->name('test');


Route::get('preview-email-application', function () {
    $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));
    $data = "Your data to be use in blade file";
    return $markdown->render("emails.application", [
        'name' => 'Van',
        'position' => 'Web developer',
        'phone' => '0909999999',
        'email' => 'testing@playing.com.vn',
        'message' => 'You can also use one of your available filesystem disks to write the sitemap to.',
        'link_your_cv' => 'https://daichi.starseed.fr/storage/files/shares/Pdf-file/An%20Nh%C3%A0n%20H%C6%B0u%20Tr%C3%AD%20-%20Bi%E1%BB%83u%20ph%C3%AD.pdf'
    ]);
});

Route::get('cache-clear', function () {

    flushCached();
    ResponseCache::clear();
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
})->name('cache-clear');

Route::get('preview-email-contact', function () {
    $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));
    $data = "Your data to be use in blade file";
    return $markdown->render("emails.contact-form", [
        'name' => 'Van',
        'province' => 'Ho Chi Minh City',
        'phone' => '0909999999',
        'email' => 'testing@playing.com.vn',
        'you_are' => 'Chưa là',
        'request_consultant' => 'Tôi muốn tìm hiểu về bảo hiểm nhân thọ.'
    ]);
});

Route::get('preview-email-contact-product', function () {
    $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));
    $data = "Your data to be use in blade file";
    return $markdown->render("emails.product-contact-form", [
        'name' => 'Van',
        'province' => 'Ho Chi Minh City',
        'phone' => '0909999999',
        'email' => 'testing@playing.com.vn',
        'you_are' => 'Chưa là',
        'request_consultant' => 'Tôi muốn tìm hiểu về bảo hiểm nhân thọ.',
        'product_name' => 'Van',
        'product' => 1,
    ]);
});

Route::get('preview-email-bang-minh-hoa', function () {
    $markdown = new \Illuminate\Mail\Markdown(view(), config('mail.markdown'));
    $data = "Your data to be use in blade file";
    return $markdown->render("emails.bang-minh-hoa", [
        'name' => 'Van',
        'DOB' => '09/09/2009',
        'product_insurance' => 'Bảo hiểm nhân thọ',
        'date_insurance' => '09/09/2999',
        'fee_insurance' => '10.000.000.000.000đ',
    ]);
});

// Xử lý gọi đa ngôn ngữ json - glossaryOfTerm.js
Route::get('/api/lang/{locale}/{file}', function ($locale, $file) {
    $filePath = resource_path("lang/{$locale}/{$file}.json");

    // Kiểm tra nếu file không tồn tại
    if (!file_exists($filePath)) {
        return response()->json(['error' => 'File not found'], 404);
    }

    // Đọc file JSON
    $content = file_get_contents($filePath);

    // Kiểm tra xem nội dung có phải JSON hợp lệ không
    try {
        $json = json_decode($content, true);
        if ($json === null && json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON format');
        }
    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }

    // Trả về dữ liệu JSON
    return response()->json($json);
});

use Illuminate\Support\Facades\Auth;

Route::get('generate-sitemap', function () {


    $credentials = [
        'mail' => 'admin1@example.com',
        'password' => 'admin',
    ];

    if (Auth::attempt($credentials)) {

        dd('success');
    }

    dd('stop');

    ini_set('max_execution_time', 30000000);

    $pages = PagesDetail::all();

    SitemapGenerator::create(env('APP_URL'))
        ->configureCrawler(function (Crawler $crawler) {
            $crawler->ignoreRobots();
            //$crawler->setMaximumDepth(1);
        })
        ->hasCrawled(function (Url $url) use ($pages) {

            $now = Carbon::now();

            foreach ($pages as $page) {
                if ($page->page != null) {
                    if ($page->page->status == 1 && $page->page->published_at < $now->toDateTimeString()) {
                        if (str_contains($url->segment(count($url->segments())), $page->alias . '-' . $page->page_id)) {
                            $url->setPriority(0.8)
                                ->setLastModificationDate($page->page->updated_at);
                            break;
                        }
                    }
                }
            }

            if (str_contains((string)$url->path(), "/en/")) {
                return;
            }

            if (str_contains((string)$url->path(), "/storage/")) {
                return;
            }

            if (str_contains((string)$url->path(), "/ket-qua-tim-kiem")) {
                return;
            }

            if (str_contains((string)$url->path(), "/images/")) {
                return;
            }

            if (str_contains((string)$url->url, "/co-hoi-nghe-nghiep?page=")) {
                return;
            }

            if (str_contains((string)$url->url, "/viec-lam-ldp?page=")) {
                return;
            }

            if (str_contains((string)$url->url, "/hoat-dong-kinh-doanh-15?page=")) {
                return;
            }

            if (str_contains((string)$url->url, "/hoat-dong-cong-dong-16?page=")) {
                return;
            }
            return $url;
        })
        ->getSitemap()
        ->writeToFile('sitemap.xml');
})->name('sitemap');

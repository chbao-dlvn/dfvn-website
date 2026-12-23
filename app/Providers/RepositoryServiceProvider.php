<?php

namespace App\Providers;

use App\Repository\Eloquent\AgentRepository;
use App\Repository\Eloquent\BannerRepository;
use App\Repository\Eloquent\CategoryPageRepository;
use App\Repository\Eloquent\LeadCalculateRepository;
use App\Repository\Eloquent\PagesRepository;
use App\Repository\Eloquent\ProvinceRepository;
use App\Repository\Eloquent\QuyDataRepository;
use App\Repository\Eloquent\QuyRepository;
use App\Repository\Eloquent\SlideRepository;
use App\Repository\Eloquent\TagRepository;
use App\Repository\Eloquent\BaseRepository;
use App\Repository\Eloquent\UserRepository;
use App\Repository\Eloquent\CategoryRepository;
use App\Repository\Eloquent\CustomerRepository;
use App\Repository\Eloquent\SettingRepository;
use App\Repository\Eloquent\ContactRepository;
use App\Repository\Eloquent\ContactUsRepository;
use App\Repository\Eloquent\LayoutRepository;
use App\Repository\Eloquent\SearchSuggestRepository;
use App\Repository\Eloquent\SearchsRepository;
use App\Repository\Eloquent\OptionsRepository;
use App\Repository\Eloquent\FormCareerRepository;
use App\Repository\Eloquent\LeadsRepository;
use App\Repository\Eloquent\InformationDisclosureRepository;
use App\Repository\Eloquent\FundReportsRepository;
use App\Repository\Eloquent\FundDocumentRepository;
use App\Repository\Eloquent\FormLiteratureRepository;
use App\Repository\Eloquent\FundReportsCafRepository;
use App\Repository\Eloquent\InvestorRelationsNewsRepository;

use App\Repository\AgentRepositoryInterface;
use App\Repository\BannerRepositoryInterface;
use App\Repository\CategoryPageRepositoryInterface;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\LeadCalculateRepositoryInterface;
use App\Repository\PagesRepositoryInterface;
use App\Repository\ProvinceRepositoryInterface;
use App\Repository\QuyDataRepositoryInterface;
use App\Repository\QuyRepositoryInterface;
use App\Repository\SlideRepositoryInterface;
use App\Repository\TagRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use App\Repository\EloquentRepositoryInterface;
use App\Repository\UserRepositoryInterface;
use App\Repository\CustomerRepositoryInterface;
use App\Repository\SettingRepositoryInterface;
use App\Repository\ContactRepositoryInterface;
use App\Repository\ContactUsRepositoryInterface;
use App\Repository\LayoutRepositoryInterface;
use App\Repository\SearchSuggestRepositoryInterface;
use App\Repository\SearchsRepositoryInterface;
use App\Repository\OptionsRepositoryInterface;
use App\Repository\FormCareerRepositoryInterface;
use App\Repository\LeadsRepositoryInterface;
use App\Repository\InformationDisclosureRepositoryInterface;
use App\Repository\FundReportsRepositoryInterface;
use App\Repository\FundDocumentRepositoryInterface;
use App\Repository\FormLiteratureRepositoryInterface;
use App\Repository\FundReportsCafRepositoryInterface;
use App\Repository\InvestorRelationsNewsRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(EloquentRepositoryInterface::class, BaseRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(InformationDisclosureRepositoryInterface::class, InformationDisclosureRepository::class);
        $this->app->bind(FundDocumentRepositoryInterface::class, FundDocumentRepository::class);
        $this->app->bind(FormLiteratureRepositoryInterface::class, FormLiteratureRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, CustomerRepository::class);
        $this->app->bind(BannerRepositoryInterface::class, BannerRepository::class);
        $this->app->bind(ProvinceRepositoryInterface::class, ProvinceRepository::class);
        $this->app->bind(AgentRepositoryInterface::class, AgentRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
        $this->app->bind(PagesRepositoryInterface::class, PagesRepository::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
        $this->app->bind(ContactUsRepositoryInterface::class, ContactUsRepository::class);
        $this->app->bind(LayoutRepositoryInterface::class, LayoutRepository::class);
        $this->app->bind(SearchSuggestRepositoryInterface::class, SearchSuggestRepository::class);
        $this->app->bind(SearchsRepositoryInterface::class, SearchsRepository::class);
        $this->app->bind(OptionsRepositoryInterface::class, OptionsRepository::class);
        $this->app->bind(FormCareerRepositoryInterface::class, FormCareerRepository::class);
        $this->app->bind(SlideRepositoryInterface::class, SlideRepository::class);
        $this->app->bind(QuyRepositoryInterface::class, QuyRepository::class);
        $this->app->bind(QuyDataRepositoryInterface::class, QuyDataRepository::class);
        $this->app->bind(LeadCalculateRepositoryInterface::class, LeadCalculateRepository::class);
        $this->app->bind(LeadsRepositoryInterface::class, LeadsRepository::class);
        $this->app->bind(FundReportsRepositoryInterface::class, FundReportsRepository::class);
        $this->app->bind(InvestorRelationsNewsRepositoryInterface::class, InvestorRelationsNewsRepository::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}

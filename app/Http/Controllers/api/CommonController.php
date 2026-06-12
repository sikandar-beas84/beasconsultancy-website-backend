<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Illuminate\Support\Facades\File;
use App\Models\Banner;
use App\Models\Career;
use App\Models\Project;
use App\Models\Client;
use App\Models\Contactus;
use App\Models\CustomerEnquiry;
use App\Models\Expert;
use App\Models\Gallery;
use App\Models\Common;
use App\Models\Logo;
use App\Models\Technologies;
use App\Models\Menu;
use App\Models\MenuContents;
use App\Models\Testimonials;
use App\Models\Seometa;
use App\Models\Social;
use App\Models\Blog;
use App\Models\BlogContent;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CommonController extends Controller
{
    protected $mail_to = '';
    function __construct(){
        $this->mail_to = "sales@beas.co.in";
        //$this->mail_to = "beasconsultancyservices@gmail.com";
    }
    //get all the data of the website home page
    public function index(Request $request) {

        $toReturn = array();
        try {
            $toReturn['banners'] = Banner::where('status', 1)->orderBy('order','DESC')->get();
            $toReturn['projects'] = Project::where('status', 1)->orderBy('order','ASC')->get();
            $toReturn['clients'] = Client::where('status', 1)->where('type',1)->orderBy('order','DESC')->get();
            $toReturn['partners'] = Client::where('status', 1)->where('type',2)->orderBy('order','DESC')->get();
            $toReturn['technologies'] = Technologies::where('status', 1)->orderBy('order','DESC')->get();
            $toReturn['testimonials'] = Testimonials::where('status', 1)->orderBy('created_at','DESC')->get();
            $toReturn['aboutus'] = Menu::whereRaw('LOWER(name) LIKE ?', ['about us'])->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['aboutus']) && !empty($toReturn['aboutus']->menu_contents) && $toReturn['aboutus']->menu_contents->contents != null) {
                $toReturn['aboutus']->menu_contents->contents = json_decode($toReturn['aboutus']->menu_contents->contents);
            }

            // for industry============================================
            $toReturn['industries'] = Menu::whereRaw('LOWER(name) LIKE ?', ['industries'])
            ->with([
                'menu_contents',
                'children.menu_contents',
                'children.children.menu_contents',
                'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();
            // Decode parent's menu_contents->contents
            if ($toReturn['industries']?->menu_contents?->contents !== null) {
                $toReturn['industries']->menu_contents->contents = json_decode($toReturn['industries']->menu_contents->contents);
            }
            // Recursively decode children and their children
            if (!empty($toReturn['industries']?->children)) {
                $this->decodeMenuContents($toReturn['industries']->children);
            }
            // for service===================end========================
            // for service===================start======================
            $toReturn['services'] = Menu::whereRaw('LOWER(name) LIKE ?', ['services'])
            ->with([
                'menu_contents',
                'children.menu_contents',
                'children.children.menu_contents',
                'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();
            // Decode parent's menu_contents->contents
            if ($toReturn['services']?->menu_contents?->contents !== null) {
                $toReturn['services']->menu_contents->contents = json_decode($toReturn['services']->menu_contents->contents);
            }
            // Recursively decode children and their children
            if (!empty($toReturn['services']?->children)) {
                $this->decodeMenuContents($toReturn['services']->children);
            }
            // for service===================end=========================

            //$toReturn['services'] = Menu::whereRaw('LOWER(name) LIKE ?', ['services'])->where('status', 1)->with('children')->orderBy('order','ASC')->first();
            $toReturn['menus'] = Menu::where('status', 1)->where('parent_id', null)->orderBy('order','ASC')->get();
            $toReturn['contactus'] = Contactus::where('status', 1)->first();
            $toReturn['logo'] = Logo::where('status',1)->first();
            $toReturn['totalclients'] = Client::where('status', 1)->where('type',1)->count();
            $toReturn['totalprojects'] = Project::where('status', 1)->count();
            $totalexpert_contents = Expert::where('status', 1)->value('contents');
            $toReturn['totalexperts'] = 0;
            if(!empty($totalexpert_contents) && $totalexpert_contents != '') {
                $totalexpert_contents = json_decode($totalexpert_contents);
                $toReturn['totalexperts'] = count($totalexpert_contents);
            }

            $toReturn['certificates'] = Gallery::where('type',1)->where('status',1)->get();
            $toReturn['whychooseus'] = Gallery::where('type',2)->where('status',1)->get();
            $toReturn['commonaboutus'] = Common::where('slug','about-us-info')->where('type', 'aboutus')->where('status',1)->get();
            $toReturn['socials'] = Social::where('status',1)->orderBy('order','ASC')->get();
            $toReturn['servicehomepage'] = Common::where('slug','service-section-homepage')->where('status',1)->first();
            $toReturn['consultanthomepage'] = Common::where('slug','consultant-section-homepage')->where('status',1)->first();
            $toReturn['technologyhomepage'] = Common::where('slug','technology-section-homepage')->where('status',1)->first();
            $toReturn['testimonialhomepage'] = Common::where('slug','testimonial-section-homepage')->where('status',1)->first();
            $toReturn['bloghomepage'] = Common::where('slug','blog-section-homepage')->where('status',1)->first();
            $toReturn['portfoliohomepage'] = Common::where('slug','portfolio-section-homepage')->where('status',1)->first();
            $toReturn['industrieshomepage'] = Common::where('slug','industry-section-homepage')->where('status',1)->first();
            $toReturn['blogs'] = Blog::with(['blog_contents'])->where('status',1)->orderBy('order','DESC')->limit(3)->get();


            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the common
    public function get_home_common (Request $request) {
        $toReturn = array();
        try {
            $toReturn['logo'] = Logo::where('status',1)->first();
            $toReturn['totalclients'] = Client::where('status', 1)->where('type',1)->count();
            $toReturn['totalprojects'] = Project::where('status', 1)->count();
            $totalexpert_contents = Expert::where('status', 1)->value('contents');
            $toReturn['totalexperts'] = 0;
            if(!empty($totalexpert_contents) && $totalexpert_contents != '') {
                $totalexpert_contents = json_decode($totalexpert_contents);
                $toReturn['totalexperts'] = count($totalexpert_contents);
            }

            $toReturn['certificates'] = Gallery::where('type',1)->where('status',1)->get();
            $toReturn['whychooseus'] = Gallery::where('type',2)->where('status',1)->get();
            $toReturn['commonaboutus'] = Common::where('slug','about-us-info')->where('type', 'aboutus')->where('status',1)->get();
            $toReturn['socials'] = Social::where('status',1)->orderBy('order','ASC')->get();
            $toReturn['servicehomepage'] = Common::where('slug','service-section-homepage')->where('status',1)->first();
            $toReturn['consultanthomepage'] = Common::where('slug','consultant-section-homepage')->where('status',1)->first();
            $toReturn['technologyhomepage'] = Common::where('slug','technology-section-homepage')->where('status',1)->first();
            $toReturn['testimonialhomepage'] = Common::where('slug','testimonial-section-homepage')->where('status',1)->first();
            $toReturn['bloghomepage'] = Common::where('slug','blog-section-homepage')->where('status',1)->first();
            $toReturn['portfoliohomepage'] = Common::where('slug','portfolio-section-homepage')->where('status',1)->first();
            $toReturn['industrieshomepage'] = Common::where('slug','industry-section-homepage')->where('status',1)->first();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the contactus
    public function get_home_contactus (Request $request) {
        $toReturn = array();
        try {
            $toReturn['contactus'] = Contactus::where('status', 1)->first();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the menus
    public function get_home_menus (Request $request) {
        $toReturn = array();
        try {
            $toReturn['menus'] = Menu::where('status', 1)->where('parent_id', null)->orderBy('order','ASC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
        //get the services
    public function get_home_services (Request $request) {
        $toReturn = array();
        try {
            $toReturn['services'] = Menu::whereRaw('LOWER(name) LIKE ?', ['services'])
            ->with([
                'menu_contents',
                'children.menu_contents',
                'children.children.menu_contents',
                'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();
            // Decode parent's menu_contents->contents
            if ($toReturn['services']?->menu_contents?->contents !== null) {
                $toReturn['services']->menu_contents->contents = json_decode($toReturn['services']->menu_contents->contents);
            }
            // Recursively decode children and their children
            if (!empty($toReturn['services']?->children)) {
                $this->decodeMenuContents($toReturn['services']->children);
            }
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
        //get the industries
    public function get_home_industries (Request $request) {
        $toReturn = array();
        try {
            $toReturn['industries'] = Menu::whereRaw('LOWER(name) LIKE ?', ['industries'])
            ->with([
                'menu_contents',
                'children.menu_contents',
                'children.children.menu_contents',
                'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();
            // Decode parent's menu_contents->contents
            if ($toReturn['industries']?->menu_contents?->contents !== null) {
                $toReturn['industries']->menu_contents->contents = json_decode($toReturn['industries']->menu_contents->contents);
            }
            // Recursively decode children and their children
            if (!empty($toReturn['industries']?->children)) {
                $this->decodeMenuContents($toReturn['industries']->children);
            }
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
        //get the aboutus
    public function get_home_aboutus (Request $request) {
        $toReturn = array();
        try {
            $toReturn['aboutus'] = Menu::whereRaw('LOWER(name) LIKE ?', ['about us'])->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['aboutus']) && !empty($toReturn['aboutus']->menu_contents) && $toReturn['aboutus']->menu_contents->contents != null) {
                $toReturn['aboutus']->menu_contents->contents = json_decode($toReturn['aboutus']->menu_contents->contents);
            }
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
       //get the testimonials
    public function get_home_testimonials (Request $request) {
        $toReturn = array();
        try {
            $toReturn['testimonials'] = Testimonials::where('status', 1)->orderBy('created_at','DESC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the technologies
    public function get_home_technologies (Request $request) {
        $toReturn = array();
        try {
            $toReturn['technologies'] = Technologies::where('status', 1)->orderBy('order','DESC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the partners
    public function get_home_partners (Request $request) {
        $toReturn = array();
        try {
            $toReturn['partners'] = Client::where('status', 1)->where('type',2)->orderBy('order','DESC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
      //get the clients
    public function get_home_clients (Request $request) {
        $toReturn = array();
        try {
            $toReturn['clients'] = Client::where('status', 1)->where('type',1)->orderBy('order','DESC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
     //get the projects
    public function get_home_projects (Request $request) {
        $toReturn = array();
        try {
            $toReturn['projects'] = Project::select('id','order','status','title','short_desc','long_desc','slug','image')->where('status', 1)->orderBy('order','ASC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
     //get the banners
    public function get_home_banners (Request $request) {
        $toReturn = array();
        try {
            $toReturn['banners'] = Banner::where('status', 1)->orderBy('order','DESC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    //get the blogs
    public function get_home_blogs (Request $request) {
        $toReturn = array();
        try {
            $toReturn['blogs'] = Blog::select('id','order','status','title','short_desc','slug','created_at','image')->with(['blog_contents'])->where('status',1)->orderBy('order','DESC')->limit(3)->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    // Recursive helper function
    function decodeMenuContents($menus)
    {
        foreach ($menus as $menu) {
            if ($menu->menu_contents?->contents !== null) {
                $menu->menu_contents->contents = json_decode($menu->menu_contents->contents);
            }

            if (!empty($menu->children)) {
                $this->decodeMenuContents($menu->children);
            }
        }
    }

    //get the all menus list with all menu childrens 
    public function menus (Request $request) {
        $toReturn = array();
        try {
            $toReturn['menus'] = Menu::where('status',1)->whereNull('parent_id')->with('children')->orderBy('order','ASC')->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the individual menu contents
    public function menuContents (Request $request) {
        $toReturn = array();
        try {
            $toReturn['contents'] = MenuContents::where('status',1)->where('menu_id',$request->menu_id)->first();
            if(!empty($toReturn['contents']) && $toReturn['contents']->contents != null) {
                $toReturn['contents']->contents = json_decode($toReturn['contents']->contents);
            }
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the logo of the website
    public function fetchLogo (Request $request) {
        $toReturn = array();
        try {
            $toReturn['logo'] = Logo::where('status',1)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Contact deatils of the website
    public function fetchContact (Request $request) {
        $toReturn = array();
        try {
            $toReturn['contact'] = Contactus::where('status',1)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    
    //get the all Career with deatils of the website (job details)
    public function fetchCareer (Request $request) {
        $toReturn = array();
        try {
            $toReturn['careers'] = Career::where('status',1)->orderBy('order','ASC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Menu Career with deatils
    public function fetchMenuCareer (Request $request) {
        $toReturn = array();
        try {
            $toReturn['career'] = Menu::whereRaw('LOWER(name) LIKE ?', ['career'])->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['career']) && !empty($toReturn['career']->menu_contents) && $toReturn['career']->menu_contents->contents != null) {
                $toReturn['career']->menu_contents->contents = json_decode($toReturn['career']->menu_contents->contents);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    
    //get the Menu About us with deatils
    public function fetchMenuAboutUs (Request $request) {
        $toReturn = array();
        try {
            $toReturn['aboutus'] = Menu::whereRaw('LOWER(name) LIKE ?', ['about us'])->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['aboutus']) && !empty($toReturn['aboutus']->menu_contents) && $toReturn['aboutus']->menu_contents->contents != null) {
                $toReturn['aboutus']->menu_contents->contents = json_decode($toReturn['aboutus']->menu_contents->contents);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Menu About us with deatils
    public function fetchMenuIndustries (Request $request) {
        $toReturn = array();
        try {
            $toReturn['industries'] = Menu::whereRaw('LOWER(name) LIKE ?', ['industries'])
            ->with([
                'menu_contents',
                'children.menu_contents',
                'children.children.menu_contents',
                'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();

            // Decode parent's menu_contents->contents
            if ($toReturn['industries']?->menu_contents?->contents !== null) {
                $toReturn['industries']->menu_contents->contents = json_decode($toReturn['industries']->menu_contents->contents);
            }

            // Recursively decode children and their children
            if (!empty($toReturn['industries']?->children)) {
                $this->decodeMenuContents($toReturn['industries']->children);
            }

            // $toReturn['industries'] = Menu::whereRaw('LOWER(name) LIKE ?', ['industries'])->with('children','menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            // if(!empty($toReturn['industries']) && !empty($toReturn['industries']->menu_contents) && $toReturn['industries']->menu_contents->contents != null) {
            //     $toReturn['industries']->menu_contents->contents = json_decode($toReturn['industries']->menu_contents->contents);
            // }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Menu About us with deatils
    public function fetchMenuSkills (Request $request) {
        $toReturn = array();
        try {
            $toReturn['skills'] = Menu::whereRaw('LOWER(name) LIKE ?', ['skills'])->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['skills']) && !empty($toReturn['skills']->menu_contents) && $toReturn['skills']->menu_contents->contents != null) {
                $toReturn['skills']->menu_contents->contents = json_decode($toReturn['skills']->menu_contents->contents);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    //get the Menu About us with deatils
    public function fetchMenuServices (Request $request) {
        $toReturn = array();
        try {
            $toReturn['services'] = Menu::whereRaw('LOWER(name) LIKE ?', ['services'])
            ->with([
                'menu_contents',
                'children' => function($query) {
                    $query->where('status', 1)
                          ->orderBy('order', 'ASC')
                          ->with([
                              'menu_contents',
                              'children' => function($q2) {
                                  $q2->where('status', 1)
                                     ->orderBy('order', 'ASC')
                                     ->with([
                                         'menu_contents',
                                         'children' => function($q3) {
                                             $q3->where('status', 1)
                                                ->orderBy('order', 'ASC')
                                                ->with('menu_contents');
                                         }
                                     ]);
                              }
                          ]);
                }
                // 'children.menu_contents',
                // 'children.children.menu_contents',
                // 'children.children.children.menu_contents'
            ])
            ->where('status', 1)
            ->orderBy('order', 'ASC')
            ->first();

            // Decode parent's menu_contents->contents
            if ($toReturn['services']?->menu_contents?->contents !== null) {
                $toReturn['services']->menu_contents->contents = json_decode($toReturn['services']->menu_contents->contents);
            }

            // Recursively decode children and their children
            if (!empty($toReturn['services']?->children)) {
                $this->decodeMenuContents($toReturn['services']->children);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the all aboutUs content with experts deatils of the website
    public function fetchExperts (Request $request) {
        $toReturn = array();
        try {
            $toReturn['careers'] = Expert::where('status',1)->first();
            if(!empty($toReturn['careers']) && $toReturn['careers']->contents != null) {
                $filter_contents = json_decode($toReturn['careers']->contents);
                $toReturn['careers']->contents = array_filter($filter_contents, function($item) {
                    return ($item->extra_status == 1);
                });
            }
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the all Project
    public function fetchProjects (Request $request) {
        $toReturn = array();
        try {
            $toReturn['projects'] = Project::where('status',1)->orderBy('order','ASC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Project By Id
    public function fetchProjectById (Request $request) {
        $toReturn = array();
        try {
            $toReturn['projects'] = Project::where('status',1)->where('id',$request->id)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get all form deatils from request & Save customer query form the contactUs form
    public function saveCustomerEnquiry_old(Request $request) {
        $toReturn = array();
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'min:3'],
                'email' => ['required','email'],
                'phone' => ['required','regex:/^\+?[0-9]{10,15}$/'],
                'subject' => ['required', 'min:3'],
                'message' => ['required', 'min:3'],
                //'file' => ['mimes:doc,docx,pdf,ppt,pptx','max:2048'],
            ], [
                'name.required' => 'Name field is required.',
                'email.required' => 'Email field is required.',
                'email.email' => 'Email field must be email address.',
                'email.unique' => 'The email has already been taken.',
                'phone.required' => 'Phone No. field is required.',
                'phone.regex' => 'Phone No. contain at least 10 digits.',
                'subject.required' => 'Subject field is required.',
                'message.required' => 'Message field is required.',
                'name.min' => 'Name must be at least 3 characters.',
                'subject.min' => 'Subject must be at least 3 characters.',
                'message.min' => 'Name must be at least 3 characters.',
                //'file.max' => 'File must not be greater than 2 MB.',
            ]);
            if($validator->fails()){
                return response()->json([
                    'status' => 'error',
                    'error' => $validator->errors(),
                ], 403);
            }

             // ðŸ”’ Google reCAPTCHA Verification
             $googleVerifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
            // Optional: bypass SSL in local only
            $httpClient = Http::asForm();
            if (app()->environment('local')) {
                $httpClient = $httpClient->withoutVerifying(); // âœ… use only in local dev
            }
            $response = $httpClient->post($googleVerifyUrl, [
                'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->input('recaptcha_token'),
                'remoteip' => $request->ip(),
            ]);
            $result = $response->json();
            if (!($result['success'] ?? false)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed reCAPTCHA verification',
                    'errors' => $result
                ], 422);
            }

            $customer_enquiry = new CustomerEnquiry();
            $customer_enquiry->name = $request->name;
            $customer_enquiry->email = $request->email;
            $customer_enquiry->phone = $request->countrycode."-".$request->phone;
            $customer_enquiry->subject = $request->subject;
            $customer_enquiry->message = $request->message;

            // $path = public_path('assets/img/enquiry');
            // if (!File::exists($path)) {
            //     File::makeDirectory($path, 0755, true); // true = recursive
            // }
            // if ($request->hasFile('file')) {
            //     $imageName = time() . '_file_enquiry.' . $request->file->extension();
            //     $request->file->move($path, $imageName);
            //     $imagePath = 'assets/img/enquiry/' . $imageName;
            //     $customer_enquiry->image = $imagePath;
            // }

            $customer_enquiry->status = 1;

            if( $customer_enquiry->save() )
            {
                
                $maildata = [
                    'subject'        => $request->subject,
                    'name'           => $request->name,
                    'email'          => $request->email,
                    'phone'          => $request->countrycode."-".$request->phone,
                    'user_message'        => $request->message,
                ];
                Mail::send('emails.contact', $maildata, function ($mail) use ($request, $maildata) {
                    $mail->to($this->mail_to)
                         ->subject($maildata['subject']);
                         
                    // âœ… Attach file if provided
                    // if ($request->hasFile('file')) {
                    //     $file = $request->file('file');
                    //     $imagePath = $maildata['imagepath'];
                    //     if (file_exists($imagePath)) {    
                    //         $mail->attach($imagePath, [
                    //             'as' => basename($imagePath),
                    //             'mime' => mime_content_type($imagePath),
                    //         ]);
                    //     } else {  
                    //         \Log::error('Resume file not found: ' . $imagePath);
                    //     }
                    // }
                });

                //send mail applicant
                $maildata_applicant = [
                    'subject' => "Thank You for Your Enquiry, " . ($request->name),
                    'body' => "We appreciate you contacting us. Our team will respond shortly.",
                ];
                Mail::send('emails.inquiry_sender', $maildata_applicant, function ($mail) use ($request, $maildata_applicant) {
                    $mail->to($request->email)
                         ->subject($maildata_applicant['subject']);
                });
                
            }
            
            return response()->json([
                'status' => 'success',
                'data' => 'Customer Enquiry has been successfully saved.',
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    
    public function saveCustomerEnquiry(Request $request)
    {
        try {

            // Log request received
            Log::channel('customer_enquiry')->info('Customer enquiry request received', [
                'ip' => $request->ip(),
                'email' => $request->email,
                'phone' => $request->countrycode . "-" . $request->phone,
                'subject' => $request->subject,
                'message' => $request->message,
                'time' => now()->toDateTimeString(),
            ]);

            $validator = Validator::make($request->all(), [
                'name' => ['required', 'min:3'],
                'email' => ['required','email'],
                'phone' => ['required','regex:/^\+?[0-9]{10,15}$/'],
                'subject' => ['required', 'min:3'],
                'message' => ['required', 'min:3'],
            ], [
                'name.required' => 'Name field is required.',
                'email.required' => 'Email field is required.',
                'email.email' => 'Email field must be email address.',
                'phone.required' => 'Phone No. field is required.',
                'phone.regex' => 'Phone No. contain at least 10 digits.',
                'subject.required' => 'Subject field is required.',
                'message.required' => 'Message field is required.',
                'name.min' => 'Name must be at least 3 characters.',
                'subject.min' => 'Subject must be at least 3 characters.',
                'message.min' => 'Name must be at least 3 characters.',
            ]);

            if ($validator->fails()) {

                Log::channel('customer_enquiry')->warning('Validation failed', [
                    'errors' => $validator->errors(),
                    'email' => $request->email,
                ]);

                return response()->json([
                    'status' => 'error',
                    'error' => $validator->errors(),
                ], 403);
            }

            // 🔒 reCAPTCHA verification
            $httpClient = Http::asForm();
            if (app()->environment('local')) {
                $httpClient = $httpClient->withoutVerifying();
            }

            $response = $httpClient->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                    'response' => $request->input('recaptcha_token'),
                    'remoteip' => $request->ip(),
                ]
            );

            $result = $response->json();

            if (!($result['success'] ?? false)) {

                Log::channel('customer_enquiry')->error('reCAPTCHA verification failed', [
                    'email' => $request->email,
                    'google_response' => $result,
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed reCAPTCHA verification',
                ], 422);
            }

            $customer_enquiry = new CustomerEnquiry();
            $customer_enquiry->name = $request->name;
            $customer_enquiry->email = $request->email;
            $customer_enquiry->phone = $request->countrycode . "-" . $request->phone;
            $customer_enquiry->subject = $request->subject;
            $customer_enquiry->message = $request->message;
            $customer_enquiry->status = 1;

            if ($customer_enquiry->save()) {

                Log::channel('customer_enquiry')->info('Customer enquiry saved', [
                    'enquiry_id' => $customer_enquiry->id,
                    'email' => $request->email,
                    'phone' => $request->countrycode . "-" . $request->phone,
                    'subject' => $request->subject,
                    'message' => $request->message,
                ]);

                // Admin mail
                Mail::send('emails.contact', [
                    'subject' => $request->subject,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->countrycode."-".$request->phone,
                    'user_message' => $request->message,
                ], function ($mail) use ($request) {
                    $mail->to($this->mail_to)
                        ->subject($request->subject);
                });

                // Applicant mail
                Mail::send('emails.inquiry_sender', [
                    'subject' => "Thank You for Your Enquiry, " . $request->name,
                    'body' => "We appreciate you contacting us. Our team will respond shortly.",
                ], function ($mail) use ($request) {
                    $mail->to($request->email)
                        ->subject("Thank You for Your Enquiry");
                });

                Log::channel('customer_enquiry')->info('Customer enquiry mails sent', [
                    'email' => $request->email,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'data' => 'Customer Enquiry has been successfully saved.',
            ], 200);

        } catch (\Throwable $th) {

            Log::channel('customer_enquiry')->critical('Customer enquiry exception', [
                'error' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine(),
            ]);

            return response()->json([
                'status' => 'error',
                'error' => 'Server error',
            ], 500);
        }
    }

    //get all form deatils from request & Save job application of cndidates form the apply job form
    public function saveApplyJob_old(Request $request) {

        $toReturn = array();
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required','min:3'],
                'email' => ['required','email'],
                'phone' => ['required','regex:/^\+?[0-9]{10,15}$/'],
                'resume' => ['required','mimes:doc,docx,pdf,ppt,pptx','max:2048'],
                'job_id' => ['required'],
                'recaptcha_token' => ['required'],
            ], [
                'name.required' => 'Name field is required.',
                'name.min' => 'Name must be at least 3 characters.',
                'email.required' => 'Email field is required.',
                'email.email' => 'Email field must be email address.',
                // 'email.unique' => 'The email has already been taken.',
                'phone.required' => 'Phone No. field is required.',
                'phone.regex' => 'Phone No. contain at least 10 digits.',
                'resume.required' => 'Resume field is required.',
                'recaptcha_token.required' => 'reCaptcha field is required.',
                'resume.max' => 'Resume must not be greater than 2 MB.',
            ]);
            if($validator->fails()){
                return response()->json([
                    'status' => 'error',
                    'error' => $validator->errors(),
                ], 422);
            }
            // ðŸ”’ Google reCAPTCHA Verification
            $googleVerifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
            // Optional: bypass SSL in local only
            $httpClient = Http::asForm();
            if (app()->environment('local')) {
                $httpClient = $httpClient->withoutVerifying(); // âœ… use only in local dev
            }
            $response = $httpClient->post($googleVerifyUrl, [
                'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->input('recaptcha_token'),
                'remoteip' => $request->ip(),
            ]);
            $result = $response->json();
            if (!($result['success'] ?? false)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed reCAPTCHA verification',
                    'errors' => $result
                ], 422);
            }

            $data = $request->only(['job_id', 'name','email','phone','type','dob','address', 'country','city','state','pincode','experience', 'resume','cover_letter','employment_status', 'countrycode']);
            $path = public_path('assets/img/resume');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true); // true = recursive
            }
            if ($request->hasFile('resume')) {
                $imageName = time() . '_Biodata.' . $request->resume->extension();
                $request->resume->move($path, $imageName);
                $imagePath = 'assets/img/resume/' . $imageName;
                $data['resume'] = $imagePath;
            }
            $data['phone'] = $request->countrycode."-".$request->phone;
            
            if( Applicant::create($data) ){

                $career = Career::find($request->job_id);

                $message = "Iâ€™m writing to apply for the " . ($career->role ?? 'career') . " position.
                Please find my resume attached.
                Thank you for considering my application. I look forward to hearing from you.";

                $maildata = [
                    'subject'        => "New Job Application Received",
                    'name'           => $request->name,
                    'email'          => $request->email,
                    'phone'          => $request->countrycode."-".$request->phone,
                    'position'       => $career->role ?? 'Career Position',
                    //'experience'     => $request->experience ?? null,
                    'message_body'   => $message ?? null,
                    'imagepath' => $imagePath
                ];
                
                Mail::send('emails.career', $maildata, function ($mail) use ($request, $maildata) {
                    $mail->to($this->mail_to)
                         ->subject($maildata['subject']);
                         
                    // âœ… Attach resume if provided
                    if ($request->hasFile('resume')) {
                        $file = $request->file('resume');
                        $imagePath = $maildata['imagepath'];
                        if (file_exists($imagePath)) {    
                            $mail->attach($imagePath, [
                                'as' => basename($imagePath),
                                'mime' => mime_content_type($imagePath),
                            ]);
                        } else {  
                            \Log::error('Resume file not found: ' . $imagePath);
                        }
                    }
                });
                
                //send mail applicant
                $maildata_applicant = [
                    'subject' => "Apply For " . ($career->role ?? 'Career Position'),
                    'body' => "Thank you for applying for the " . ($career->role ?? 'career') . " position at BEAS Consultancy & Services Pvt. Ltd.",
                ];
                Mail::send('emails.career_applicant', $maildata_applicant, function ($mail) use ($request, $maildata_applicant) {
                    $mail->to($request->email)
                         ->subject($maildata_applicant['subject']);
                });

            }
             
            
            return response()->json([
                'status' => 'success',
                'data' => 'Your job application has been accepted.',
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    
    public function saveApplyJob_latest_old(Request $request)
    {
        // $uploadPath = "/home/dpozelce/api.beasconsultancy.com/public/assets/img/resume";
        // dd($uploadPath);
    try {

        /* ---------------- VALIDATION ---------------- */
        $validator = Validator::make($request->all(), [
            'name'             => ['required','min:3'],
            'email'            => ['required','email'],
            'phone'            => ['required','regex:/^\+?[0-9]{10,15}$/'],
            'resume'           => ['required','mimes:doc,docx,pdf,ppt,pptx','max:2048'],
            'job_id'           => ['required'],
            'recaptcha_token'  => ['required'],
        ], [
            'name.required'        => 'Name field is required.',
            'name.min'             => 'Name must be at least 3 characters.',
            'email.required'       => 'Email field is required.',
            'email.email'          => 'Email field must be email address.',
            'phone.required'       => 'Phone No. field is required.',
            'phone.regex'          => 'Phone No. contain at least 10 digits.',
            'resume.required'      => 'Resume field is required.',
            'resume.max'           => 'Resume must not be greater than 2 MB.',
            'recaptcha_token.required' => 'reCaptcha field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'error'  => $validator->errors(),
            ], 422);
        }

        /* ---------------- RECAPTCHA VERIFY ---------------- */
        $httpClient = Http::asForm();
        if (app()->environment('local')) {
            $httpClient = $httpClient->withoutVerifying();
        }

        $response = $httpClient->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->recaptcha_token,
                'remoteip' => $request->ip(),
            ]
        );

        $result = $response->json();

        if (!($result['success'] ?? false)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed reCAPTCHA verification',
            ], 422);
        }

        /* ---------------- SAVE DATA ---------------- */
        $data = $request->only([
            'job_id','name','email','type','dob','address','country',
            'city','state','pincode','experience','cover_letter',
            'employment_status','countrycode'
        ]);

        /* ---------------- FILE UPLOAD ---------------- */
        $resumePathRelative = null;
        $resumePathAbsolute = null;

        $uploadPath = "/home/dpozelce/api.beasconsultancy.com/assets/img/resume";
        
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }
        
        if ($request->hasFile('resume')) {
            $fileName = time().'_Biodata.'.$request->resume->extension();
            $request->resume->move($uploadPath, $fileName);
        
            $resumePathRelative = 'assets/img/resume/'.$fileName;
            $data['resume'] = $resumePathRelative; // save ONLY this in DB
        }

        $data['phone'] = $request->countrycode . "-" . $request->phone;

        /* ---------------- INSERT DB ---------------- */
        Applicant::create($data);

        $career = Career::find($request->job_id);

        /* ---------------- ADMIN MAIL ---------------- */
        $maildata = [
            'subject'      => 'New Job Application Received',
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $data['phone'],
            'position'     => $career->role ?? 'Career Position',
            'message_body' => "I'm writing to apply for the ".($career->role ?? 'career')." position.
                               Please find my resume attached.",
        ];

        Mail::send('emails.career', $maildata, function ($mail) use ($maildata, $resumePathRelative) {
            $mail->to($this->mail_to)
                 ->subject($maildata['subject']);
        
            // Convert relative path to absolute server path
            $resumePathAbsolute = '/home/dpozelce/api.beasconsultancy.com/' . $resumePathRelative;
        
            if ($resumePathAbsolute && file_exists($resumePathAbsolute)) {
                $mail->attach($resumePathAbsolute, [
                    'as'   => basename($resumePathAbsolute),
                    'mime' => mime_content_type($resumePathAbsolute),
                ]);
            } else {
                \Log::error('Resume file missing: '.$resumePathAbsolute);
            }
        });

        /* ---------------- APPLICANT MAIL ---------------- */
        Mail::send('emails.career_applicant', [
            'subject' => 'Apply For '.$career->role,
            'body'    => 'Thank you for applying for the '.$career->role.' position at BEAS Consultancy & Services Pvt. Ltd.',
        ], function ($mail) use ($request, $career) {
            $mail->to($request->email)
                 ->subject('Apply For '.$career->role);
        });

        /* ---------------- RESPONSE ---------------- */
        return response()->json([
            'status' => 'success',
            'data'   => 'Your job application has been accepted.',
        ], 200);

    } catch (\Throwable $th) {

        \Log::error($th);

        return response()->json([
            'status' => 'error',
            'error'  => $th->getMessage(),
        ], 500);
    }
}
    
    public function saveApplyJob(Request $request)
    {
    try {

        /* ================= REQUEST RECEIVED ================= */
        Log::channel('job_application')->info('Job application request received', [
            'ip'     => $request->ip(),
            'email'  => $request->email,
            'job_id' => $request->job_id,
            'time'   => now()->toDateTimeString(),
        ]);

        /* ================= VALIDATION ================= */
        $validator = Validator::make($request->all(), [
            'name'             => ['required','min:3'],
            'email'            => ['required','email'],
            'phone'            => ['required','regex:/^\+?[0-9]{10,15}$/'],
            'resume'           => ['required','mimes:doc,docx,pdf,ppt,pptx','max:2048'],
            'job_id'           => ['required'],
            'recaptcha_token'  => ['required'],
        ], [
            'name.required'        => 'Name field is required.',
            'name.min'             => 'Name must be at least 3 characters.',
            'email.required'       => 'Email field is required.',
            'email.email'          => 'Email field must be email address.',
            'phone.required'       => 'Phone No. field is required.',
            'phone.regex'          => 'Phone No. contain at least 10 digits.',
            'resume.required'      => 'Resume field is required.',
            'resume.max'           => 'Resume must not be greater than 2 MB.',
            'recaptcha_token.required' => 'reCaptcha field is required.',
        ]);

        if ($validator->fails()) {

            Log::channel('job_application')->warning('Validation failed', [
                'email'  => $request->email,
                'errors' => $validator->errors(),
            ]);

            return response()->json([
                'status' => 'error',
                'error'  => $validator->errors(),
            ], 422);
        }

        /* ================= RECAPTCHA VERIFY ================= */
        $httpClient = Http::asForm();
        if (app()->environment('local')) {
            $httpClient = $httpClient->withoutVerifying();
        }

        $response = $httpClient->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret'   => env('GOOGLE_RECAPTCHA_SECRET'),
                'response' => $request->recaptcha_token,
                'remoteip' => $request->ip(),
            ]
        );

        $result = $response->json();

        if (!($result['success'] ?? false)) {

            Log::channel('job_application')->error('reCAPTCHA verification failed', [
                'email' => $request->email,
                'ip'    => $request->ip(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Failed reCAPTCHA verification',
            ], 422);
        }

        /* ================= SAVE DATA ================= */
        $data = $request->only([
            'job_id','name','email','type','dob','address','country',
            'city','state','pincode','experience','cover_letter',
            'employment_status','countrycode'
        ]);

        /* ================= FILE UPLOAD ================= */
        $resumePathRelative = null;

        $uploadPath = "/home/dpozelce/api.beasconsultancy.com/assets/img/resume";

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);

            Log::channel('job_application')->info('Resume directory created', [
                'path' => $uploadPath,
            ]);
        }

        if ($request->hasFile('resume')) {
            $fileName = time().'_Biodata.'.$request->resume->extension();
            $request->resume->move($uploadPath, $fileName);

            $resumePathRelative = 'assets/img/resume/'.$fileName;
            $data['resume'] = $resumePathRelative;

            Log::channel('job_application')->info('Resume uploaded', [
                'email' => $request->email,
                'file'  => $resumePathRelative,
            ]);
        }

        $data['phone'] = $request->countrycode . "-" . $request->phone;

        /* ================= INSERT DB ================= */
        Applicant::create($data);

        Log::channel('job_application')->info('Applicant saved to database', [
            'email'  => $request->email,
            'job_id' => $request->job_id,
        ]);

        $career = Career::find($request->job_id);

        /* ================= ADMIN MAIL ================= */
        $maildata = [
            'subject'      => 'New Job Application Received',
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $data['phone'],
            'position'     => $career->role ?? 'Career Position',
            'message_body' => "I'm writing to apply for the ".($career->role ?? 'career')." position.
                               Please find my resume attached.",
        ];

        Mail::send('emails.career', $maildata, function ($mail) use ($maildata, $resumePathRelative) {
            $mail->to($this->mail_to)
                 ->subject($maildata['subject']);

            $resumePathAbsolute = '/home/dpozelce/api.beasconsultancy.com/' . $resumePathRelative;

            if ($resumePathRelative && file_exists($resumePathAbsolute)) {
                $mail->attach($resumePathAbsolute);
            } else {
                Log::channel('job_application')->error('Resume file missing for email', [
                    'path' => $resumePathAbsolute,
                ]);
            }
        });

        Log::channel('job_application')->info('Admin mail sent', [
            'email' => $request->email,
        ]);

        /* ================= APPLICANT MAIL ================= */
        Mail::send('emails.career_applicant', [
            'subject' => 'Apply For '.$career->role,
            'body'    => 'Thank you for applying for the '.$career->role.' position at BEAS Consultancy & Services Pvt. Ltd.',
        ], function ($mail) use ($request, $career) {
            $mail->to($request->email)
                 ->subject('Apply For '.$career->role);
        });

        Log::channel('job_application')->info('Applicant confirmation mail sent', [
            'email' => $request->email,
        ]);

        /* ================= RESPONSE ================= */
        return response()->json([
            'status' => 'success',
            'data'   => 'Your job application has been accepted.',
        ], 200);

    } catch (\Throwable $th) {

        Log::channel('job_application')->critical('Job application exception', [
            'message' => $th->getMessage(),
            'file'    => $th->getFile(),
            'line'    => $th->getLine(),
        ]);

        return response()->json([
            'status' => 'error',
            'error'  => 'Server error',
        ], 500);
    }
}
    //get the Project By Id
    public function fetchCasestudyBySlug(Request $request) {
        $toReturn = array();
        try {
            $toReturn['casestudy'] = Project::where('slug',$request->slug)->where('status',1)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Individual Project By Id
    public function fetchIndividualCasestudy(Request $request) {
        $toReturn = array();
        try {
            $toReturn['casestudy'] = Project::where('id',$request->query('id'))->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Menu casestudy
    public function fetchMenuCasestudy (Request $request) {
        $toReturn = array();
        try {
            $toReturn['casestudy'] = Menu::where('slug', 'casestudy')->with('menu_contents')->where('status', 1)->orderBy('order','ASC')->first();
            if(!empty($toReturn['casestudy']) && !empty($toReturn['casestudy']->menu_contents) && $toReturn['casestudy']->menu_contents->contents != null) {
                $toReturn['casestudy']->menu_contents->contents = json_decode($toReturn['casestudy']->menu_contents->contents);
            }
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the all fetchCommonAboutus list with all menu childrens 
    public function fetchCommonAboutus (Request $request) {
        $toReturn = array();
        try {
            $toReturn['commonaboutus'] = Common::where('slug','about-us-info')->where('type', 'aboutus')->where('status',1)->get();
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the fetchSeoData 
    public function fetchSeo (Request $request) {
        $toReturn = array();
        try {
            $toReturn['seoallmeta'] = Seometa::get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    public function fetchSeoBySlug (Request $request) {
        $toReturn = array();
        try {
            $toReturn['seometa'] = Seometa::where('page_slug',$request->slug)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
          
    //get the all Socials
    public function fetchSocials (Request $request) {
        $toReturn = array();
        try {
            $toReturn['socials'] = Social::where('status',1)->orderBy('order','ASC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the all Faq
    public function fetchFaqs (Request $request) {
        $toReturn = array();
        try {
            $toReturn['faqs'] = Common::where('slug','faq')->where('status',1)->orderBy('id','ASC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the all Common
    public function fetchAllCommon (Request $request) {
        $toReturn = array();
        try {
            $toReturn['common'] = Common::where('status',1)->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    //get the Project By Id
    public function saveBlogComment(Request $request) {

        $toReturn = array();
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required','min:3'],
                'email' => ['required','email'],
                'url' => ['required','string'],
                'comment' => ['required','string'],
                'blog_id' => ['required'],
            ], [
                'name.required' => 'Name field is required.',
                'name.min' => 'Name must be at least 3 characters.',
                'email.required' => 'Email field is required.',
                'email.email' => 'Email field must be email address.',
                // 'email.unique' => 'The email has already been taken.',
                'url.required' => 'Website field is required.',
                'comment.required' => 'Comment field is required.',
            ]);
            if($validator->fails()){
                return response()->json([
                    'status' => 'error',
                    'error' => $validator->errors(),
                ], 422);
            }
            $data = $request->only(['blog_id', 'name','email','url','comment']);

            $blog = Blog::where('id',$request->blog_id)->first();

            
            if(empty($blog)){
                return response()->json([
                    'status' => 'error',
                    'data' => 'Comment not found.',
                ], 200);
            }else{
                if(BlogContent::create($data)){
                    return response()->json([
                        'status' => 'success',
                        'data' => 'Comment has been successfully submited.',
                    ], 200);
                }else{
                    return response()->json([
                        'status' => 'error',
                        'data' => 'Comment not Save.',
                    ], 200);
                }
            }
              
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

    //get the Blog By Id
    public function fetchBlogBySlug(Request $request) {
        $toReturn = array();
        try {
            $toReturn['blog'] = Blog::with(['blog_contents'])->where('slug',$request->slug)->first();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
    //get the All Blogs
    public function fetchBlogs(Request $request) {
        $toReturn = array();
        try {
            $toReturn['blogs'] = Blog::select('id','title','slug','short_desc','image','created_at')->with(['blog_contents'])->where('status','1')->orderBy('order','DESC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }

     //get the All Clients
     public function fetchClients(Request $request) {
        $toReturn = array();
        try {
            $toReturn['clients'] = Client::where('status', 1)->where('type',1)->orderBy('order','DESC')->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $toReturn,
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['error' => $th->getMessage(),'status' => 'error'], 500);
        }
    }
}

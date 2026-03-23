use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

public function index()
{
    $totalProjects = Project::count();
    $activeProjects = Project::where('status', 'Ongoing')->count();
    $completedProjects = Project::where('status', 'Completed')->count();

    $totalTasks = Task::count();
    $myTasks = Task::where('assigned_to', Auth::id())->count();

    return view('dashboard', compact(
        'totalProjects',
        'activeProjects',
        'completedProjects',
        'totalTasks',
        'myTasks'
    ));
}
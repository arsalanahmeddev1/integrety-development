@extends(Auth::user()->hasRole('Admin') ? 'layouts.admin.app' : (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app'))
@section('title', $page_title)
@push('css')
<style>  
    .submittal-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .submittal-header {
        background: linear-gradient(to right, rgb(169 169 169), rgb(48 47 47)) !important;
        color: white;
        padding: 25px;
        text-align: center;
        position: relative;
    }
    
    .submittal-title {
        font-size: 2rem;
        font-weight: 600;
        margin: 0;
        margin-bottom: 10px;
    }
    
    .submittal-subtitle {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
    }
    
    .section-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 4px solid #a9a9a9;
    }
    
    .section-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 10px;
        color: #a9a9a9;
        font-size: 1.2rem;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        display: block;
        font-size: 0.95rem;
    }
    
    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .form-control:focus {
        border-color: #a9a9a9;
        box-shadow: 0 0 0 0.2rem rgba(169, 169, 169, 0.15);
        background: white;
        outline: none;
    }
    
    .btn {
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }
    
    .btn-primary {
        background: linear-gradient(to right, rgb(169 169 169), rgb(48 47 47)) !important;
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(169, 169, 169, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .btn-success {
        background: #28a745;
        color: white;
    }
    
    .btn-success:hover {
        background: #218838;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    
    .back-btn {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255,255,255,0.2);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 20px;
        padding: 8px 15px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    
    .back-btn:hover {
        background: rgba(255,255,255,0.3);
        color: white;
        text-decoration: none;
    }
    
    .workflow-info {
        background: #e3f2fd;
        border: 1px solid #bbdefb;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .workflow-info h6 {
        color: #1976d2;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .workflow-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 15px;
    }
    
    .workflow-step {
        text-align: center;
        flex: 1;
        position: relative;
    }
    
    .workflow-step:not(:last-child)::after {
        content: '→';
        position: absolute;
        right: -15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: #1976d2;
        font-weight: bold;
    }
    
    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #1976d2;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-size: 1.1rem;
    }
    
    .step-text {
        font-size: 0.8rem;
        color: #1976d2;
        font-weight: 500;
    }
    
    .required-field {
        color: #dc3545;
        font-weight: bold;
    }
    
    .help-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 5px;
    }
    
    @media (max-width: 768px) {
        .submittal-title {
            font-size: 1.5rem;
        }
        
        .section-card {
            padding: 20px;
        }
        
        .workflow-steps {
            flex-direction: column;
            gap: 15px;
        }
        
        .workflow-step:not(:last-child)::after {
            content: '↓';
            right: 50%;
            top: auto;
            bottom: -15px;
            transform: translateX(50%);
        }
    }
</style>
@endpush

@section('content')
<section class="content"> 
            <div class="col-12">
                <div class="submittal-card">
                    <!-- Header Section -->
                    <div class="submittal-header">
                        <a href="{{ route('submittal.index') }}" class="back-btn">
                            <i class="fa fa-arrow-left"></i> Back to Submittals
                        </a>
                        <h1 class="submittal-title">Create New Submittal</h1>
                        <p class="submittal-subtitle">Submit documents, drawings, specifications, or proposals for project review</p>
                    </div>
                    
                    <div class="row p-4">
                        <div class="col-lg-8">
                            <!-- Workflow Information -->
                            <div class="workflow-info">
                                <h6><i class="fa fa-info-circle"></i> How Submittal Process Works</h6>
                                <p class="mb-0">When you create a submittal, it will be sent to the admin for review. The admin can approve, request revisions, or reject your submission.</p>
                                
                                <div class="workflow-steps">
                                    <div class="workflow-step">
                                        <div class="step-icon">
                                            <i class="fa fa-plus"></i>
                                        </div>
                                        <div class="step-text">Create Submittal</div>
                                    </div>
                                    <div class="workflow-step">
                                        <div class="step-icon">
                                            <i class="fa fa-paper-plane"></i>
                                        </div>
                                        <div class="step-text">Submit for Review</div>
                                    </div>
                                    <div class="workflow-step">
                                        <div class="step-icon">
                                            <i class="fa fa-search"></i>
                                        </div>
                                        <div class="step-text">Admin Reviews</div>
                                    </div>
                                    <div class="workflow-step">
                                        <div class="step-icon">
                                            <i class="fa fa-check"></i>
                                        </div>
                                        <div class="step-text">Approved/Rejected</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Create Submittal Form -->
                            <div class="section-card">
                                <h3 class="section-title">
                                    <i class="fa fa-file-text"></i>
                                    Submittal Details
                                </h3>
                                
                                <form action="{{ route('submittal.store') }}" id="regform" method="post" accept-charset="utf-8">
                                    @csrf
                                    
                                    <div class="form-group">
                                        <label for="project_id" class="form-label">
                                            Project <span class="required-field">*</span>
                                        </label>
                                        <select name="project_id" class="form-control" id="project_id" required>
                                            <option value="">Select a project</option>
                                            @foreach($projects as $project)
                                                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                                    {{ $project->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('project_id')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">Choose the project this submittal is for</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="title" class="form-label">
                                            Submittal Title <span class="required-field">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               name="title" 
                                               id="title"
                                               value="{{ old('title') }}" 
                                               placeholder="Enter a descriptive title for your submittal" 
                                               required>
                                        @error('title')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">Examples: "Electrical Panel Specifications", "Floor Plan Drawings", "Material Approval Request"</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="description" class="form-label">
                                            Description (Optional)
                                        </label>
                                        <textarea class="form-control" 
                                                  name="description" 
                                                  id="description"
                                                  rows="4" 
                                                  placeholder="Provide additional details about this submittal...">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">Add any relevant information that will help the admin understand your submission</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="submittal_type" class="form-label">
                                            Submittal Type
                                        </label>
                                        <select name="submittal_type" class="form-control" id="submittal_type">
                                            <option value="">Select type (optional)</option>
                                            <option value="drawing" {{ old('submittal_type') == 'drawing' ? 'selected' : '' }}>Drawing</option>
                                            <option value="specification" {{ old('submittal_type') == 'specification' ? 'selected' : '' }}>Specification</option>
                                            <option value="material" {{ old('submittal_type') == 'material' ? 'selected' : '' }}>Material Approval</option>
                                            <option value="proposal" {{ old('submittal_type') == 'proposal' ? 'selected' : '' }}>Proposal</option>
                                            <option value="other" {{ old('submittal_type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('submittal_type')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="priority" class="form-label">
                                            Priority Level
                                        </label>
                                        <select name="priority" class="form-control" id="priority">
                                            <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                        </select>
                                        @error('priority')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="due_date" class="form-label">
                                            Due Date (Optional)
                                        </label>
                                        <input type="date" 
                                               class="form-control" 
                                               name="due_date" 
                                               id="due_date"
                                               value="{{ old('due_date') }}">
                                        @error('due_date')
                                            <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">Set a deadline for this submittal review</div>
                                    </div>
                                    
                                    <div class="form-group mt-4">
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa fa-plus"></i> Create Submittal
                                        </button>
                                        <a href="{{ route('submittal.index') }}" class="btn btn-secondary ml-2">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <!-- Help Information -->
                            <div class="section-card">
                                <h3 class="section-title">
                                    <i class="fa fa-question-circle"></i>
                                    What is a Submittal?
                                </h3>
                                <p>A submittal is a document, drawing, specification, or proposal that needs to be reviewed and approved by the project administrator.</p>
                                
                                <h6 class="mt-3 mb-2">Common Submittal Types:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fa fa-check text-success"></i> Technical drawings</li>
                                    <li><i class="fa fa-check text-success"></i> Material specifications</li>
                                    <li><i class="fa fa-check text-success"></i> Equipment approvals</li>
                                    <li><i class="fa fa-check text-success"></i> Design proposals</li>
                                    <li><i class="fa fa-check text-success"></i> Compliance documents</li>
                                </ul>
                            </div>
                            
                            <!-- Status Information -->
                            <div class="section-card">
                                <h3 class="section-title">
                                    <i class="fa fa-info-circle"></i>
                                    Status Information
                                </h3>
                                <p>After creating your submittal, it will have one of these statuses:</p>
                                
                                <div class="mb-2">
                                    <span class="badge badge-warning">Pending</span>
                                    <small class="ml-2">Awaiting admin review</small>
                                </div>
                                <div class="mb-2">
                                    <span class="badge badge-success">Approved</span>
                                    <small class="ml-2">Accepted by admin</small>
                                </div>
                                <div class="mb-2">
                                    <span class="badge badge-danger">Needs Revision</span>
                                    <small class="ml-2">Requires changes</small>
                                </div>
                                <div class="mb-2">
                                    <span class="badge badge-info">Sent to</span>
                                    <small class="ml-2">Forwarded to vendor</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
	</section>
@endsection
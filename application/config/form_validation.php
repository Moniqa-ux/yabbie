<?php

$config = array(
    
    'adminLogin' => array(
        
        array(
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
            )
        ), 
        
        array(
            'field' => 'userName',
            'label' => 'User Name',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'alpha_numeric'   => '%s must be valid. For example, johndoe, johndoe123'
            )            
        ),
        
    ),
    
    'ResetPassword' => array(
        
        array(
            'field' => 'OldPassowrd',
            'label' => 'Old Passowrd',
            'rules' => 'trim|required|max_length[25]|min_length[6]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s must be between 6-25 characters long.',
                'max_length'    => '%s must be between 6-25 characters long.'
            )            
        ),
        
        array(
            'field' => 'NewPassowrd',
            'label' => 'New Password',
            'rules' => 'trim|required|max_length[25]|min_length[6]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s must be between 6-25 characters long.',
                'max_length'    => '%s must be between 6-25 characters long.'
            )            
        ),
        
        array(
            'field' => 'Re-TypePassowrd',
            'label' => 'Re-Type Passowrd',
            'rules' => 'trim|required|max_length[25]|min_length[6]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s must be between 6-25 characters long.',
                'max_length'    => '%s must be between 6-25 characters long.'
            )            
        ),
        
    ),

    'settings' => array(

        array(
            'field' => 'firstName',
            'label' => 'First Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'lastName',
            'label' => 'Last Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),

        array(
            'field' => 'gender',
            'label' => 'gender',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),

        array(
            'field' => 'dateOfBirth',
            'label' => 'dateOfBirth',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|callback_emailIsUnique|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'emailIsUnique'  => '%s is already taken.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
            )
        ),        
        
        array(
            'field' => 'phoneNumber',
            'label' => 'Phone Number',
            'rules' => 'trim|required|max_length[11]|min_length[10]|xss_clean|callback_phoneIsUnique'
        ),
        
        array(
            'field' => 'address',
            'label' => 'Address',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'city',
            'label' => 'City',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'state',
            'label' => 'State',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'postCode',
            'label' => 'Post Code',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),

        array(
            'field' => 'country',
            'label' => 'Country',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
            )            
        ),

        
    ),
        
        
    'AddUser' => array(
        
        array(
            'field' => 'firstName',
            'label' => 'First Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'lastName',
            'label' => 'Last Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|is_unique[users.email]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_unique'     => '%s is already taken.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
            )
        ),
        
        array(
            'field' => 'userName',
            'label' => 'User Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha_numeric|is_unique[users.userName]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_unique'     => '%s is already taken.',
                'alpha_numeric'   => '%s must be valid. For example, johndoe, johndoe123'
            )            
        ),
        
        array(
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required|max_length[25]|min_length[6]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s must be between 6-25 characters long.',
                'max_length'    => '%s must be between 6-25 characters long.'
            )            
        ),
        
        array(
            'field' => 'userType',
            'label' => 'User Type',
            'rules' => 'trim|required|is_natural_no_zero',
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'phone',
            'label' => 'Phone Number',
            'rules' => 'trim|max_length[11]|min_length[10]|xss_clean|is_unique[users.phoneNumber]'
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
    ),
    
    'UpdateUser' => array(
        
        array(
            'field' => 'firstName',
            'label' => 'First Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'lastName',
            'label' => 'Last Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha'     => 'Only letters are allowed, numbers and space are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|callback_emailIsUnique|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'emailIsUnique'  => '%s is already taken.',
                'valid_email'   => '%s must be valid. For example, johndoe@example.com'
            )
        ),
        
        array(
            'field' => 'userName',
            'label' => 'User Name',
            'rules' => 'trim|required|max_length[20]|min_length[3]|alpha_numeric|callback_userNameIsUnique|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'userNameIsUnique'     => '%s is already taken.',
                'alpha_numeric'   => '%s must be valid. For example, johndoe, johndoe123'
            )            
        ),
        
        array(
            'field' => 'password',
            'label' => 'Password',
            'rules' => 'trim|required|max_length[25]|min_length[6]|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s must be between 6-25 characters long.',
                'max_length'    => '%s must be between 6-25 characters long.'
            )            
        ),
        
        array(
            'field' => 'userType',
            'label' => 'User Type',
            'rules' => 'trim|required|is_natural_no_zero',
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

        
        array(
            'field' => 'phone',
            'label' => 'Phone Number',
            'rules' => 'trim|max_length[11]|min_length[10]|xss_clean|callback_phoneIsUnique'
        ),
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
    ),
    
    'addCompany' => array(
        
        array(
            'field' => 'companyName',
            'label' => 'Company Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|is_unique[companies.company_name]|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),
    
    'updateCompany' => array(
        
        array(
            'field' => 'companyName',
            'label' => 'Company Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|callback_companyNameIsUnique|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'companyNameIsUnique'  => '%s is already Exists.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),
    
    'addRole' => array(
        
        array(
            'field' => 'roleName',
            'label' => 'Role Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|is_unique[roles.role_name]|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    

    'updateRole' => array(
        
        array(
            'field' => 'roleName',
            'label' => 'Role Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|callback_roleNameIsUnique|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'roleNameIsUnique'  => '%s is already Exists.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    
    
    'addPermission' => array(
        
        array(
            'field' => 'controllerName',
            'label' => 'Controller Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'actionName',
            'label' => 'Action Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|is_unique[permissions.action_name]|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'isCrud',
            'label' => 'Is Crud',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',

            )            
        ),
        
        array(
            'field' => 'sortOrder',
            'label' => 'Sort Order',
            'rules' => 'trim|required|is_natural|xss_clean',
            
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    
    
    'updatePermission' => array(
        
        array(
            'field' => 'controllerName',
            'label' => 'Controller Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'actionName',
            'label' => 'Action Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|callback_permissionActionNameIsUnique|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'permissionActionNameIsUnique' => '%s is already Exists.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'isCrud',
            'label' => 'Is Crud',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'sortOrder',
            'label' => 'Sort Order',
            'rules' => 'trim|required|is_natural_no_zero|xss_clean',
            
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    
    
    'addAccessControl' => array(
        
        array(
            'field' => 'role',
            'label' => 'Role',
            'rules' => 'trim|required|is_natural_no_zero|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'permission',
            'label' => 'Permission',
            'rules' => 'trim|required|is_natural_no_zero|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        

        array(
            'field' => 'permissionCreate',
            'label' => 'Permission Create',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),

        array(
            'field' => 'permissionUpdate',
            'label' => 'Permission Update',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        

        array(
            'field' => 'permissionView',
            'label' => 'Permission View',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'permissionDelete',
            'label' => 'Permission Delete',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
        
        
    ),
    
    'updateAccessControl' => array(
        
        array(
            'field' => 'role',
            'label' => 'Role',
            'rules' => 'trim|required|is_natural_no_zero|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'permission',
            'label' => 'Permission',
            'rules' => 'trim|required|is_natural_no_zero|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        

        array(
            'field' => 'permissionCreate',
            'label' => 'Permission Create',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),

        array(
            'field' => 'permissionUpdate',
            'label' => 'Permission Update',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        

        array(
            'field' => 'permissionView',
            'label' => 'Permission View',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),        
        
        array(
            'field' => 'permissionDelete',
            'label' => 'Permission Delete',
            'rules' => 'trim|required|is_natural|xss_clean',
            'errors' => array(
                'required'        => '%s is Required field.',
                'is_natural'      => '%s is Required field.',
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),        
        
        
        
    ),
    
    'addLeadStatus' => array(
        
        array(
            'field' => 'statusName',
            'label' => 'Status Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'leadType',
            'label' => 'Lead Type',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|is_unique[permissions.action_name]|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    
    
    'updateLeadStatus' => array(
        
        array(
            'field' => 'statusName',
            'label' => 'Status Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'leadType',
            'label' => 'Lead Type',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|is_unique[permissions.action_name]|xss_clean',
            'errors' => array(
                'required'  => '%s is Required field.',
                'alpha_numeric_spaces'     => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )            
        ),
        
        array(
            'field' => 'status',
            'label' => 'Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),

    ),    
    
    'addLead' => array(
        
        array(
            'field' => 'firstName',
            'label' => 'First Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )
        ),
        
        array(
            'field' => 'lastName',
            'label' => 'Last Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )
        ),
        
        array(
            'field' => 'email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'valid_email' => '%s Address is not Valid.'
            )
        ),
        
        array(
            'field' => 'phone1',
            'label' => 'Phone Number',
            'rules' => 'trim|required|max_length[11]|min_length[10]|xss_clean'
        ),        
        
        array(
            'field' => 'DateofAccident',
            'label' => 'Date of Accident',
            'rules' => 'trim|required|xss_clean'
        ),        

        array(
            'field' => 'postcode',
            'label' => 'Post Code',
            'rules' => 'trim|required|regex_match[/^([A-PR-UWYZ0-9][A-HK-Y0-9][AEHMNPRTVXY0-9]?[ABEHMNPRVWXY0-9]? {1,2}[0-9][ABD-HJLN-UW-Z]{2}|GIR 0AA)$/]|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'regex_match' => '%s is not Valid.'
            )
        ),
    ),
    
    'updateLead' => array(
        
        array(
            'field' => 'firstName',
            'label' => 'First Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )
        ),
        
        array(
            'field' => 'lastName',
            'label' => 'Last Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )
        ),
        
        array(
            'field' => 'phone1',
            'label' => 'Phone Number',
            'rules' => 'trim|required|max_length[11]|min_length[10]|xss_clean'
        ),        
        
    ),
    
    'updateChangeLeadStatus' => array(
        
//        array(
//            'field' => 'firstName',
//            'label' => 'First Name',
//            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
//            'errors' => array(
//                'required' => '%s is Required field.',
//                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
//            )
//        ),
//        
//        array(
//            'field' => 'lastName',
//            'label' => 'Last Name',
//            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
//            'errors' => array(
//                'required' => '%s is Required field.',
//                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
//            )
//        ),
//        
//        array(
//            'field' => 'phone1',
//            'label' => 'Phone Number',
//            'rules' => 'trim|required|max_length[11]|min_length[10]|xss_clean'
//        ),        
        
        array(
            'field' => 'status',
            'label' => 'Lead Status',
            'rules' => 'trim|required|xss_clean',
            'errors' => array(
                'required'                => '%s is Required field.',
                'is_natural_no_zero'      => '%s is Required field.',
            )            
        ),                
        
    ),
    
    'addLeadsBatch' => array(
        
        array(
            'field' => 'batchName',
            'label' => 'Batch Name',
            'rules' => 'trim|required|max_length[30]|min_length[3]|alpha_numeric_spaces|xss_clean',
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric_spaces' => 'Only letters, Numbers and space are allowed, Special Characters are not allowed for %s.'
            )
        ),
        
    ),
    
    'addLeadNote' => array(
        
        array(
            'field' => 'note',
            'label' => 'Note',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    'updateLeadNote' => array(
        
        array(
            'field' => 'note',
            'label' => 'Note',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
    ),
    
    
    'addVendor' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendorName',
            'label' => 'Vendor Name',
            'rules' => 'trim|required|max_length[50]|min_length[3]|is_unique[vendors.vendor_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorShortName',
            'label' => 'vendor Short Name',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[vendors.vendor_shortname]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorTitle',
            'label' => 'Vendor Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorSlug',
            'label' => 'Vendor Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[vendors.vendor_slug]|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'vendorShortDescription',
            'label' => 'Vendor Short Description',
            'rules' => 'trim|required|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorDescription',
            'label' => 'Vendor Description',
            'rules' => 'trim|required|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Vendor Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    'UpdateVendor' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendorName',
            'label' => 'Vendor Name',
            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[50]|min_length[3]|callback_vendorNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'vendorNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorShortName',
            'label' => 'vendor Short Name',
            'rules' => 'trim|max_length[50]|min_length[3]|callback_vendorshortNameIsUnique|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'vendorshortNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        
        array(
           
            'field' => 'vendorTitle',
            'label' => 'Vendor Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorSlug',
            'label' => 'Vendor Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|callback_vendorSlugIsUnique|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'vendorSlugIsUnique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'vendorShortDescription',
            'label' => 'Vendor Short Description',
            'rules' => 'trim|required|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorDescription',
            'label' => 'Vendor Description',
            'rules' => 'trim|required|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Vendor Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    'addCertification' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor',
            'label' => 'Vendor',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationName',
            'label' => 'Certification Name',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[50]|min_length[3]|is_unique[certifications.certification_name]|xss_clean',
            'rules' => 'trim|required|max_length[50]|min_length[3]|is_unique[certifications.certification_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationShortName',
            'label' => 'Certification Short Name',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[certifications.certification_shortname]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationVersion',
            'label' => 'Certification Version',
            'rules' => 'trim|max_length[50]|min_length[3]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationTitle',
            'label' => 'Certification Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationSlug',
            'label' => 'Certification Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[certifications.certification_slug]|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'certificationShortDescription',
            'label' => 'Certification Short Description',
            'rules' => 'trim|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationDescription',
            'label' => 'Certification Description',
            'rules' => 'trim|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Certification Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationLanguage',
            'label' => 'Certification Language',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationLanguageOfficial',
            'label' => 'Certification Language Official',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationLevel',
            'label' => 'Certification Level',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationAudience',
            'label' => 'Certification Audience',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        
        array(
           
            'field' => 'certificationTechnologies',
            'label' => 'Certification Technologies',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationTopics',
            'label' => 'Certification Topics',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationReleaseDate',
            'label' => 'Certification ReleaseDate',
            'rules' => 'trim|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'regex_match' => '%s Field is Not matching.'
            )
            
        ),
        
        
        array(
           
            'field' => 'certificationExpiryDate',
            'label' => 'Certification ExpiryDate',
            'rules' => 'trim|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'required' => '%s Field is Not matching.'
            )
            
        ),
        
    ),
    
    'updateCertification' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor',
            'label' => 'Vendor',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'certificationName',
            'label' => 'Certification Name',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[50]|min_length[3]|callback_certificationNameIsUnique|xss_clean',
            'rules' => 'trim|required|max_length[50]|min_length[3]|callback_certificationNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'certificationNameIsUnique'     => '%s is already exists.',
            )
            
        ),

        array(
           
            'field' => 'certificationShortName',
            'label' => 'Certification Short Name',
            'rules' => 'trim|max_length[50]|min_length[3]|callback_certificationShortNameIsUnique|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'certificationShortNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationVersion',
            'label' => 'Certification Version',
            'rules' => 'trim|max_length[50]|min_length[3]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationTitle',
            'label' => 'Certification Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationSlug',
            'label' => 'Certification Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|callback_certificationSlugIsUnique|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'certificationSlugIsUnique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'certificationShortDescription',
            'label' => 'Certification Short Description',
            'rules' => 'trim|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationDescription',
            'label' => 'Certification Description',
            'rules' => 'trim|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Certification Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
     
        array(
           
            'field' => 'certificationLanguage',
            'label' => 'Certification Language',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'certificationLanguageOfficial',
            'label' => 'Certification Language Official',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationLevel',
            'label' => 'Certification Level',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationAudience',
            'label' => 'Certification Audience',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        
        array(
           
            'field' => 'certificationTechnologies',
            'label' => 'Certification Technologies',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationTopics',
            'label' => 'Certification Topics',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'certificationReleaseDate',
            'label' => 'Certification ReleaseDate',
            'rules' => 'trim|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'regex_match' => '%s Field is Not matching.'
            )
            
        ),
        
        
        array(
           
            'field' => 'certificationExpiryDate',
            'label' => 'Certification ExpiryDate',
            'rules' => 'trim|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'required' => '%s Field is Not matching.'
            )
            
        ),
        
        
    ),
 
    
    'vendorContentADD' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendorTitle',
            'label' => 'Vendor Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
            )
            
        ),

        array(
           
            'field' => 'vendorShortDescription',
            'label' => 'Vendor Short Description',
            'rules' => 'trim|required|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
            )
            
        ),
        
        array(
           
            'field' => 'vendorDescription',
            'label' => 'Vendor Description',
            'rules' => 'trim|required|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
            )
            
        ),

        array(
           
            'field' => 'vendorContentType',
            'label' => 'Vendor Content Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Vendor Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
    ),
    
    
    'venderSEOContent' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_title',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_keywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|required|regex_match[/^([A-Za-z0-9{ } , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_description',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|required|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_type',
            'label' => 'Vendor SEO Content Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_status',
            'label' => 'Vendor SEO Content Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
    ),

    
    'certificationSeoContent' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_title',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_keywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|required|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_description',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|required|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_type',
            'label' => 'Certification SEO Content Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_status',
            'label' => 'Certification SEO Content Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    
    'examSEOContent' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_title',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_keywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|required|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|required|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_seo_meta_description',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|required|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_type',
            'label' => 'Exam SEO Content Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'                
            )
            
        ),
        
        array(
           
            'field' => 'vendor_seo_content_status',
            'label' => 'Exam SEO Content Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    
// dddddddddddddddddddd

    'addExam' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'vendor',
            'label' => 'Vendor',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'certifications',
            'label' => 'Certifications',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_name',
            'label' => 'Exam Name',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[50]|min_length[3]|is_unique[certifications.certification_name]|xss_clean',
            'rules' => 'trim|required|max_length[50]|min_length[3]|is_unique[exams.exam_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_short_name',
            'label' => 'Exam Short Name',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[exams.exam_short_name]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_version',
            'label' => 'Exam Version',
            'rules' => 'trim|max_length[50]|min_length[3]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'product_version',
            'label' => 'Product Version',
            'rules' => 'trim|max_length[50]|min_length[3]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_code',
            'label' => 'Exam Version',
            'rules' => 'trim|required|max_length[50]|min_length[3]|is_unique[exams.exam_code]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_price',
            'label' => 'Exam Price',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        
        array(
           
            'field' => 'exam_slug',
            'label' => 'Exam Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[exams.exam_slug]|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'practice_exam_slug',
            'label' => 'Practice Exam Slug',
            'rules' => 'trim|max_length[50]|min_length[3]|is_unique[exams.practice_exam_slug]|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'exam_short_description',
            'label' => 'Exam Short Description',
            'rules' => 'trim|max_length[255]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_description',
            'label' => 'Exam Description',
            'rules' => 'trim|max_length[50000]|min_length[8]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            
            'errors' => array(
                'min_length'  => '%s min 3 Characters is Required.',
                'max_length'    => '%s Allow Only 255 Characters in Length.',
                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|min_length[8]|max_length[50000]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'min_length'    => '%s min 8 Characters is Required.',                
                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Certification Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'exam_languages',
            'label' => 'Exam Language',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',
            )
            
        ),
        
        array(
           
            'field' => 'official_exam_language',
            'label' => 'Exam Language Official',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'exam_level',
            'label' => 'Exam Level',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'exam_audience',
            'label' => 'Exam Audience',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        
        array(
           
            'field' => 'exam_technologies',
            'label' => 'Exam Technologies',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'exam_topics',
            'label' => 'Exam Topics',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
                'alpha_numeric' => '%s is Required field.',                
            )
            
        ),
        
        array(
           
            'field' => 'exam_release_date',
            'label' => 'Exam Release Date',
            'rules' => 'trim|required|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'required' => '%s Field is Required.',
                'regex_match' => '%s Field is Not matching.'
            )
            
        ),
        
        
        array(
           
            'field' => 'exam_expiry_date',
            'label' => 'Exam Expiry Date',
            'rules' => 'trim|required|regex_match[/^\d{4}-\d{2}-\d{2}/i]|xss_clean',
            
            'errors' => array(
                'required' => '%s Field is Required.',
                'regex_match' => '%s Field is Not matching.'
                
            )
            
        ),
        
    ),
    
    'updateExamQuestions' => array(
        
        array(
            'field' => 'exam_question_official',
            'label' => 'Exam Question Official',
//            'rules' => 'trim|required|numeric|xss_clean',
            'rules' => 'trim|required|integer|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
//                'numeric'      => '%s only numbers are allowed.',
                'integer'      => '%s only numbers are allowed.',
            )
        ), 
        
        array(
            'field' => 'exam_num_questions',
            'label' => 'Exam Num Questions',
            'rules' => 'trim|required|integer|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'integer'      => '%s only numbers are allowed.',
            )            
        ),
        
    ),
    
    'updateDumpPrice' => array(
        
        array(
            'field' => 'exam_price',
            'label' => 'Exam Dump Price',
            'rules' => 'trim|required|numeric|xss_clean',
            'errors' => array(
                'required'      => '%s is Required field.',
                'numeric'      => '%s only numbers are allowed.',
            )
        ), 
        
    ),
    
///////////////////////////////////////// New Website Admin Panel Validation //////////////////////////////////
//
///////////////////////////////////////// Add Category Validation Rules //////////////////////////////////////
    
    'addCategory' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'CategoryName',
            'label' => 'Category Name',
            'rules' => 'trim|required|is_unique[categories.category_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryShortName',
            'label' => 'Category Short Name',
            'rules' => 'trim|is_unique[categories.category_shortname]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryTitle',
            'label' => 'Category Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategorySlug',
            'label' => 'Category Slug',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'CategoryShortDescription',
            'label' => 'Category Short Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryDescription',
            'label' => 'Category Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Category Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
    
///////////////////////////////////////////////////////////// UpdateCategory //////////////////////////////////

    'UpdateCategory' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'CategoryName',
            'label' => 'Category Name',
            'rules' => 'trim|required|callback_categoryNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'categoryNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryShortName',
            'label' => 'Category Short Name',
            'rules' => 'trim|callback_categoryshortNameIsUnique|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'categoryshortNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        
        array(
           
            'field' => 'CategoryTitle',
            'label' => 'Category Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategorySlug',
            'label' => 'Category Slug',
            'rules' => 'trim|callback_categorySlugIsUnique|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'categorySlugIsUnique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'CategoryShortDescription',
            'label' => 'Category Short Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryDescription',
            'label' => 'Category Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Category Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
///////////////////////////////////////// Add Category Validation Rules //////////////////////////////////////
    
    'addSubCategory' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'CategoryName',
            'label' => 'Sub Category Name',
            'rules' => 'trim|required|is_unique[categories.category_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryShortName',
            'label' => 'Sub Category Short Name',
            'rules' => 'trim|is_unique[categories.category_shortname]|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryTitle',
            'label' => 'Sub Category Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategorySlug',
            'label' => 'Sub Category Slug',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'CategoryShortDescription',
            'label' => 'Sub Category Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryDescription',
            'label' => 'Sub Category Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Sub Category Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),
    
///////////////////////////////////////////////////////////// UpdateCategory //////////////////////////////////

    'UpdateSubCategory' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'CategoryName',
            'label' => 'Sub Category Name',
            'rules' => 'trim|required|callback_subCategoryNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'subCategoryNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryShortName',
            'label' => 'Sub Category Short Name',
            'rules' => 'trim|callback_subCategoryshortNameIsUnique|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'subCategoryshortNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        
        array(
           
            'field' => 'CategoryTitle',
            'label' => 'Sub Category Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'CategorySlug',
            'label' => 'Sub Category Slug',
            'rules' => 'trim|callback_subCategorySlugIsUnique|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'subCategorySlugIsUnique'     => '%s is already exists.',                
            )
            
        ),

        array(
           
            'field' => 'CategoryShortDescription',
            'label' => 'Sub Category Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'CategoryDescription',
            'label' => 'Sub Category Description',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[255]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Sub Category Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
    ),

//////////////////////////////////////// addPage //////////////////////////////////////

    'addPage' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageName',
            'label' => 'Page Name',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|is_unique[pages.page_name]|xss_clean',
            'rules' => 'trim|required|is_unique[pages.page_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageTitle',
            'label' => 'Page Title',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageSlug',
            'label' => 'Page Slug',
//            'rules' => 'trim|required|max_length[15]|min_length[3]|regex_match[/^([a-z-])+$/i]|is_unique[pages.page_slug]|xss_clean',
            'rules' => 'trim|required|is_unique[pages.page_slug]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Page Content',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Page Layout',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'parentPage',
            'label' => 'Parent Page',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageType',
            'label' => 'Page Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'pageOrder',
            'label' => 'Page Order',
            'rules' => 'trim|is_natural_no_zero|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
        
    ),

////////////////////////////////////// UpdatePage /////////////////////////////////////////
    
    'UpdatePage' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageName',
            'label' => 'Page Name',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|callback_pageNameIsUnique|xss_clean',
            'rules' => 'trim|required|callback_pageNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'pageNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageTitle',
            'label' => 'Page Title',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
//                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageSlug',
            'label' => 'Page Slug',
//            'rules' => 'trim|required|max_length[15]|min_length[3]|regex_match[/^([a-z-])+$/i]|callback_pageSlugIsUnique|xss_clean',
            'rules' => 'trim|required|callback_pageSlugIsUnique|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'pageSlugIsUnique'     => '%s is already exists.',                
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Page Content',
            'rules' => 'trim',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Page Layout',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'pageType',
            'label' => 'Page Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'parentPage',
            'label' => 'Parent Page',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        
        
        array(
           
            'field' => 'pageOrder',
            'label' => 'Page Order',
            'rules' => 'trim|is_natural_no_zero|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
    ),

//////////////////////////////////////// addPost //////////////////////////////////////

    'addPost' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageName',
            'label' => 'Post Title',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|is_unique[pages.page_name]|xss_clean',
            'rules' => 'trim|required|is_unique[posts.post_title]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageSlug',
            'label' => 'Post Slug',
//            'rules' => 'trim|required|max_length[15]|min_length[3]|regex_match[/^([a-z-])+$/i]|is_unique[pages.page_slug]|xss_clean',
            'rules' => 'trim|required|is_unique[posts.post_slug]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'is_unique'     => '%s is already exists.',                
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Post Content',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Post Layout',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'Sub Category',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'parentPage',
            'label' => 'Post Display On Page',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
    ),

//////////////////////////////////////// UpdatePost //////////////////////////////////////

    'updatePost' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageName',
            'label' => 'Post Title',
//            'rules' => 'trim|required|regex_match[/^([a-z ])+$/i]|max_length[15]|min_length[3]|is_unique[pages.page_name]|xss_clean',
            'rules' => 'trim|required|callback_postTitleIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.',
                'postTitleIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'pageSlug',
            'label' => 'Post Slug',
//            'rules' => 'trim|required|max_length[15]|min_length[3]|regex_match[/^([a-z-])+$/i]|is_unique[pages.page_slug]|xss_clean',
            'rules' => 'trim|required|callback_postSlugIsUnique|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters are allowed, Numbers, Special Characters, Space are not allowed for %s.',
                'postSlugIsUnique'     => '%s is already exists.',                
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Post Content',
            'rules' => 'trim',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Post Layout',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'Sub Category',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match'   => 'Only letters, space are allowed, Numbers, Special Characters are not allowed for %s.'                
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
//            'rules' => 'trim|regex_match[/^([A-Za-z0-9 , ])+$/i]|max_length[50]|min_length[3]|xss_clean',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 255 Characters in Length.',
//                'regex_match' => 'Example: Hello, Hello World, etc. Seo Keyworks Separated With , Sign. <br>Please Follow The Example / Formate. Otherwise System will consider only one keyword.<br>Special Characters are not allowed for %s'
            )
            
        ),
        
        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
//                'required'      => '%s is Required field.',
//                'min_length'    => '%s min 8 Characters is Required.',                
//                'max_length'    => '%s Allow Only 50000 Characters in Length.',
//                'alpha_numeric_spaces' => 'Special Characters are not allowed for %s.',
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'parentPage',
            'label' => 'Post Display On Page',
            'rules' => 'trim|alpha_numeric|xss_clean',
            
            'errors' => array(
//                'required' => '%s is Required field.'
            )
            
        ),
        
    ),


// dumps questions validation rules start from here.    

    'addMenu' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'menuName',
            'label' => 'Menu Name',
            'rules' => 'trim|required|is_unique[menus.menu_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space, Numbers are allowed, Special Characters are not allowed for %s.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'menu_display_position',
            'label' => 'Menu Display Position',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
    ),    
    
    'updatedMenu' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'menuName',
            'label' => 'Menu Name',
            'rules' => 'trim|required|callback_menuNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
//                'min_length'  => '%s min 3 Characters is Required.',
//                'max_length'    => '%s Allow Only 50 Characters in Length.',
//                'regex_match'   => 'Only letters, space, Numbers are allowed, Special Characters are not allowed for %s.',
                'menuNameIsUnique'     => '%s is already exists.',
            )
            
        ),
        
        array(
           
            'field' => 'menu_display_position',
            'label' => 'Menu Display Position',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'status',
            'label' => 'Page Type',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        
        

    ),    
    

// Form validation for packages modules 
    
    'AddPackage' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'subCategory',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageName',
            'label' => 'Package Name',
            'rules' => 'trim|required|is_unique[packages.package_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),

        array(
           
            'field' => 'PackageShortDescription',
            'label' => 'Package Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackagePrice',
            'label' => 'Package Price',
            'rules' => 'trim|xss_clean|required|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageTitle',
            'label' => 'Package Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Package Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageFeatureTitle',
            'label' => 'Package Feature Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageServiceTitle',
            'label' => 'Package Service Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Discount',
            'label' => 'Discount',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'is_package_display_on_home_page',
            'label' => 'Is Package Display on Home Page',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'pageLayout',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'allowComments',
            'label' => 'Allow Comments',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'status',
            'label' => 'Package Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        

    ),    


// Form validation for edit package modules 
    
    'EditPackage' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'subCategory',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageName',
            'label' => 'Package Name',
            'rules' => 'trim|required|callback_subPackageNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'subPackageNameIsUnique'     => '%s is already exists.',
            )
            
        ),

        array(
           
            'field' => 'PackageShortDescription',
            'label' => 'Package Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackagePrice',
            'label' => 'Package Price',
            'rules' => 'trim|xss_clean|required|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageTitle',
            'label' => 'Package Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Package Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageFeatureTitle',
            'label' => 'Package Feature Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageServiceTitle',
            'label' => 'Package Service Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Discount',
            'label' => 'Discount',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'is_package_display_on_home_page',
            'label' => 'Is Package Display on Home Page',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'pageLayout',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'allowComments',
            'label' => 'Allow Comments',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'status',
            'label' => 'Package Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        

    ),    

// Form validation for Services modules 
    
    'AddService' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'Sub Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageName',
            'label' => 'Service Name',
            'rules' => 'trim|required|is_unique[services.service_name]|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'is_unique'     => '%s is already exists.',
            )
            
        ),

        array(
           
            'field' => 'PackageShortDescription',
            'label' => 'Service Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackagePrice',
            'label' => 'Service Price',
            'rules' => 'trim|xss_clean|required|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageVat',
            'label' => 'Service Vat',
            'rules' => 'trim|xss_clean|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageTitle',
            'label' => 'Service Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Service Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Discount',
            'label' => 'Service Discount',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'is_package_display_on_home_page',
            'label' => 'Is Service Display on Home Page',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Service Layout',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'allowComments',
            'label' => 'Allow Comments',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'status',
            'label' => 'Service Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        

    ),    

// Form validation for Services modules 
    
    'EditService' => array(

        array(
           
            'field' => 'company',
            'label' => 'Company',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'category',
            'label' => 'Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'subCategory',
            'label' => 'Sub Category',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackageName',
            'label' => 'Service Name',
            'rules' => 'trim|required|callback_subServiceNameIsUnique|xss_clean',
            
            'errors' => array(
                'required'      => '%s is Required field.',
                'subServiceNameIsUnique'     => '%s is already exists.',
            )
            
        ),

        array(
           
            'field' => 'PackageShortDescription',
            'label' => 'Service Short Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PackagePrice',
            'label' => 'Service Price',
            'rules' => 'trim|xss_clean|required|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageVat',
            'label' => 'Service Vat',
            'rules' => 'trim|xss_clean|min_length[1]|regex_match[/^[0-9]+(\.[0-9]{0,2})?$/]',
            
            'errors' => array(
//                'required' => '%s is Required field.',
//                'regex_match' => 'Invalid Price. Please Use: 100, 99.7, etc',
            )
            
        ),
        
        array(
           
            'field' => 'PackageTitle',
            'label' => 'Service Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageContent',
            'label' => 'Service Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Discount',
            'label' => 'Service Discount',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'is_package_display_on_home_page',
            'label' => 'Is Service Display on Home Page',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'pageLayout',
            'label' => 'Service Layout',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'allowComments',
            'label' => 'Allow Comments',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaTitle',
            'label' => 'Seo Meta Title',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaKeywords',
            'label' => 'Seo Meta Keywords',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'seoMetaDescription',
            'label' => 'Seo Meta Description',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'status',
            'label' => 'Service Status',
            'rules' => 'trim|required|alpha_numeric|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),        

    ),    

    
// Form validation for Register Client modules 
    
    'register_client' => array(

        array(
           
            'field' => 'title',
            'label' => 'Title',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'Firstname',
            'label' => 'First Name',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Lastname',
            'label' => 'Last Name',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Phone',
            'label' => 'Phone',
            'rules' => 'trim|required|max_length[11]|min_length[10]|is_unique[users.phoneNumber]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|is_unique[users.email]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Username',
            'label' => 'User Name',
            'rules' => 'trim|required|is_unique[users.userName]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Password',
            'label' => 'Password',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'NameNumber',
            'label' => 'Number',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Street',
            'label' => 'Street',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
//        array(
//           
//            'field' => 'Locality',
//            'label' => 'Locality',
//            'rules' => 'trim|required|xss_clean',
//            
//            'errors' => array(
//                'required' => '%s is Required field.'
//            )
//            
//        ),
        
        array(
           
            'field' => 'Town',
            'label' => 'Town',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
//        array(
//           
//            'field' => 'County',
//            'label' => 'County',
//            'rules' => 'trim|required|xss_clean',
//            
//            'errors' => array(
//                'required' => '%s is Required field.'
//            )
//            
//        ),
        
        array(
           
            'field' => 'PostCode',
            'label' => 'Post Code',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Country',
            'label' => 'Country',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'terms',
            'label' => 'terms',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => 'You must agree to our terms and conditions to register with us.'
            )
            
        ),
        
        
        
            
    ),        

// Form validation for buy now modules 
    
    'pay_now' => array(

        array(
           
            'field' => 'title',
            'label' => 'Title',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'Firstname',
            'label' => 'First Name',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Lastname',
            'label' => 'Last Name',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Phone',
            'label' => 'Phone',
            'rules' => 'trim|required|max_length[11]|min_length[10]|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Email',
            'label' => 'Email',
            'rules' => 'trim|required|valid_email|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'NameNumber',
            'label' => ' House Name / Number',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Street',
            'label' => 'Street',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Town',
            'label' => 'Town',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'PostCode',
            'label' => 'Post Code',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'Country',
            'label' => 'Country',
            'rules' => 'trim|required|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'payment_option',
            'label' => 'Payment Option',
            'rules' => 'trim|required|xss_clean',

            'errors' => array(
                'required' => '%s is Required field.'
            )            
            
        ),
        
        
        
            
    ),        


    
    'verify_documents' => array(

        array(
           
            'field' => 'profile_picture_status',
            'label' => 'Profile Picture Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'driving_license_status',
            'label' => 'Driving License Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'pco_license_certificate_status',
            'label' => 'PCO License Certificate Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'pco_card_status',
            'label' => 'PCO Card Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'ni_number_status',
            'label' => 'NI Number Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'vehicle_logbook_status',
            'label' => 'Vehicle Logbook Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'mot_certificate_status',
            'label' => 'MOT Certificate Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'insurance_certificate_status',
            'label' => 'Insurance Certificate Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),
        
        array(
           
            'field' => 'phv_certificate_status',
            'label' => 'PHV Certificate Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'vehicle_picture_status',
            'label' => 'Vehicle Picture Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'hire_agreement_status',
            'label' => 'Hire Agreement Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        array(
           
            'field' => 'permission_letter_status',
            'label' => 'Permission Letter Status',
            'rules' => 'trim|xss_clean',
            
            'errors' => array(
                'required' => '%s is Required field.'
            )
            
        ),

        
        
        
            
    ),       
    
    
    
);
?>
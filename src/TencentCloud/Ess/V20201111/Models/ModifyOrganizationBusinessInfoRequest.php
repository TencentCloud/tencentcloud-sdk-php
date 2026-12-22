<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Ess\V20201111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyOrganizationBusinessInfo请求参数结构体
 *
 * @method UserInfo getOperator() 获取<p>执行本接口操作的员工信息。<br>注: <code>在调用此接口时，请确保指定的员工已获得所需的接口调用权限，并具备接口传入的相应资源的数据权限。</code></p>
 * @method void setOperator(UserInfo $Operator) 设置<p>执行本接口操作的员工信息。<br>注: <code>在调用此接口时，请确保指定的员工已获得所需的接口调用权限，并具备接口传入的相应资源的数据权限。</code></p>
 * @method Agent getAgent() 获取<p>代理相关应用信息，如集团主企业代子企业操作的场景中ProxyOrganizationId必填</p>
 * @method void setAgent(Agent $Agent) 设置<p>代理相关应用信息，如集团主企业代子企业操作的场景中ProxyOrganizationId必填</p>
 * @method string getBizLicenseResourceId() 获取<p>企业营业执照或相关证照图片的 resourceId，需提前通过<a href="https://qian.tencent.com/developers/companyApis/templatesAndFiles/UploadFiles">上传文件接口</a>获取后传入。<br>注意：电子签<b>不会</b>对上传的营业执照图片做 OCR 识别，该图片仅作为企业信息变更的凭证留存；企业最新的名称、法人、地址等信息仍需通过本接口的其它字段显式传入。</p>
 * @method void setBizLicenseResourceId(string $BizLicenseResourceId) 设置<p>企业营业执照或相关证照图片的 resourceId，需提前通过<a href="https://qian.tencent.com/developers/companyApis/templatesAndFiles/UploadFiles">上传文件接口</a>获取后传入。<br>注意：电子签<b>不会</b>对上传的营业执照图片做 OCR 识别，该图片仅作为企业信息变更的凭证留存；企业最新的名称、法人、地址等信息仍需通过本接口的其它字段显式传入。</p>
 * @method string getOrganizationName() 获取<p>变更后的最新工商登记企业名称。<br>仅当企业名称发生变更时传入，未变更则不传（系统自动沿用电子签侧当前企业名称）。<br></p>
 * @method void setOrganizationName(string $OrganizationName) 设置<p>变更后的最新工商登记企业名称。<br>仅当企业名称发生变更时传入，未变更则不传（系统自动沿用电子签侧当前企业名称）。<br></p>
 * @method string getAddress() 获取<p>变更后的企业注册地址。<br>仅当地址发生变更时传入，未变更则不传；传入后系统会自动解析省/市/区。<br></p>
 * @method void setAddress(string $Address) 设置<p>变更后的企业注册地址。<br>仅当地址发生变更时传入，未变更则不传；传入后系统会自动解析省/市/区。<br></p>
 * @method string getLegalName() 获取<p>变更后的最新工商登记法人姓名。<br>仅当法人发生变更时传入，未变更则不传（系统自动沿用当前法人姓名）。</p>
 * @method void setLegalName(string $LegalName) 设置<p>变更后的最新工商登记法人姓名。<br>仅当法人发生变更时传入，未变更则不传（系统自动沿用当前法人姓名）。</p>
 * @method string getNewLegalMobile() 获取<p>新法人的手机号。<br>仅当法人发生变更时传入，用于向新法人发送短信通知。<br>需为合法的手机号或固定电话格式。</p>
 * @method void setNewLegalMobile(string $NewLegalMobile) 设置<p>新法人的手机号。<br>仅当法人发生变更时传入，用于向新法人发送短信通知。<br>需为合法的手机号或固定电话格式。</p>
 * @method string getOrganizationType() 获取<p>变更后的企业类型。<br>仅当企业类型发生变更时传入，未变更则不传（沿用当前类型）。<br>目前仅支持个体工商户（INDIVIDUALBIZ）变更为企业（ENTERPRISE）。</p><p>枚举值：</p><ul><li>INDIVIDUALBIZ： 个体工商户</li><li>ENTERPRISE： 企业</li></ul>
 * @method void setOrganizationType(string $OrganizationType) 设置<p>变更后的企业类型。<br>仅当企业类型发生变更时传入，未变更则不传（沿用当前类型）。<br>目前仅支持个体工商户（INDIVIDUALBIZ）变更为企业（ENTERPRISE）。</p><p>枚举值：</p><ul><li>INDIVIDUALBIZ： 个体工商户</li><li>ENTERPRISE： 企业</li></ul>
 * @method string getSubOrganizationId() 获取<p>被打标企业（目标企业）organization_id<br>当企业调用创建<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成企业认证链接，用户通过链接认证企业，生成的子企业Id.长度须32 位。可通过回调<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>或者接口<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a></p><p>注意：<br><strong>传入时须同时传SubAdminUserId；</strong><br>被打标企业（目标企业）的子企业 ID（organization_id）。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会生成对应的子企业 ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a><br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a><br>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubAdminUserId。</p>
 * @method void setSubOrganizationId(string $SubOrganizationId) 设置<p>被打标企业（目标企业）organization_id<br>当企业调用创建<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成企业认证链接，用户通过链接认证企业，生成的子企业Id.长度须32 位。可通过回调<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>或者接口<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a></p><p>注意：<br><strong>传入时须同时传SubAdminUserId；</strong><br>被打标企业（目标企业）的子企业 ID（organization_id）。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会生成对应的子企业 ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a><br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a><br>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubAdminUserId。</p>
 * @method string getSubAdminUserId() 获取<p>被打标企业（目标企业）userId，与 SubOrganizationId 成对传入。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会返回对应的子企业操作人ID，也称超管ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>  参数为AdminUserId<br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a> 参数为AuthRecords[].OperatorUserId</p><p>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubOrganizationId。</p>
 * @method void setSubAdminUserId(string $SubAdminUserId) 设置<p>被打标企业（目标企业）userId，与 SubOrganizationId 成对传入。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会返回对应的子企业操作人ID，也称超管ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>  参数为AdminUserId<br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a> 参数为AuthRecords[].OperatorUserId</p><p>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubOrganizationId。</p>
 */
class ModifyOrganizationBusinessInfoRequest extends AbstractModel
{
    /**
     * @var UserInfo <p>执行本接口操作的员工信息。<br>注: <code>在调用此接口时，请确保指定的员工已获得所需的接口调用权限，并具备接口传入的相应资源的数据权限。</code></p>
     */
    public $Operator;

    /**
     * @var Agent <p>代理相关应用信息，如集团主企业代子企业操作的场景中ProxyOrganizationId必填</p>
     */
    public $Agent;

    /**
     * @var string <p>企业营业执照或相关证照图片的 resourceId，需提前通过<a href="https://qian.tencent.com/developers/companyApis/templatesAndFiles/UploadFiles">上传文件接口</a>获取后传入。<br>注意：电子签<b>不会</b>对上传的营业执照图片做 OCR 识别，该图片仅作为企业信息变更的凭证留存；企业最新的名称、法人、地址等信息仍需通过本接口的其它字段显式传入。</p>
     */
    public $BizLicenseResourceId;

    /**
     * @var string <p>变更后的最新工商登记企业名称。<br>仅当企业名称发生变更时传入，未变更则不传（系统自动沿用电子签侧当前企业名称）。<br></p>
     */
    public $OrganizationName;

    /**
     * @var string <p>变更后的企业注册地址。<br>仅当地址发生变更时传入，未变更则不传；传入后系统会自动解析省/市/区。<br></p>
     */
    public $Address;

    /**
     * @var string <p>变更后的最新工商登记法人姓名。<br>仅当法人发生变更时传入，未变更则不传（系统自动沿用当前法人姓名）。</p>
     */
    public $LegalName;

    /**
     * @var string <p>新法人的手机号。<br>仅当法人发生变更时传入，用于向新法人发送短信通知。<br>需为合法的手机号或固定电话格式。</p>
     */
    public $NewLegalMobile;

    /**
     * @var string <p>变更后的企业类型。<br>仅当企业类型发生变更时传入，未变更则不传（沿用当前类型）。<br>目前仅支持个体工商户（INDIVIDUALBIZ）变更为企业（ENTERPRISE）。</p><p>枚举值：</p><ul><li>INDIVIDUALBIZ： 个体工商户</li><li>ENTERPRISE： 企业</li></ul>
     */
    public $OrganizationType;

    /**
     * @var string <p>被打标企业（目标企业）organization_id<br>当企业调用创建<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成企业认证链接，用户通过链接认证企业，生成的子企业Id.长度须32 位。可通过回调<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>或者接口<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a></p><p>注意：<br><strong>传入时须同时传SubAdminUserId；</strong><br>被打标企业（目标企业）的子企业 ID（organization_id）。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会生成对应的子企业 ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a><br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a><br>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubAdminUserId。</p>
     */
    public $SubOrganizationId;

    /**
     * @var string <p>被打标企业（目标企业）userId，与 SubOrganizationId 成对传入。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会返回对应的子企业操作人ID，也称超管ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>  参数为AdminUserId<br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a> 参数为AuthRecords[].OperatorUserId</p><p>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubOrganizationId。</p>
     */
    public $SubAdminUserId;

    /**
     * @param UserInfo $Operator <p>执行本接口操作的员工信息。<br>注: <code>在调用此接口时，请确保指定的员工已获得所需的接口调用权限，并具备接口传入的相应资源的数据权限。</code></p>
     * @param Agent $Agent <p>代理相关应用信息，如集团主企业代子企业操作的场景中ProxyOrganizationId必填</p>
     * @param string $BizLicenseResourceId <p>企业营业执照或相关证照图片的 resourceId，需提前通过<a href="https://qian.tencent.com/developers/companyApis/templatesAndFiles/UploadFiles">上传文件接口</a>获取后传入。<br>注意：电子签<b>不会</b>对上传的营业执照图片做 OCR 识别，该图片仅作为企业信息变更的凭证留存；企业最新的名称、法人、地址等信息仍需通过本接口的其它字段显式传入。</p>
     * @param string $OrganizationName <p>变更后的最新工商登记企业名称。<br>仅当企业名称发生变更时传入，未变更则不传（系统自动沿用电子签侧当前企业名称）。<br></p>
     * @param string $Address <p>变更后的企业注册地址。<br>仅当地址发生变更时传入，未变更则不传；传入后系统会自动解析省/市/区。<br></p>
     * @param string $LegalName <p>变更后的最新工商登记法人姓名。<br>仅当法人发生变更时传入，未变更则不传（系统自动沿用当前法人姓名）。</p>
     * @param string $NewLegalMobile <p>新法人的手机号。<br>仅当法人发生变更时传入，用于向新法人发送短信通知。<br>需为合法的手机号或固定电话格式。</p>
     * @param string $OrganizationType <p>变更后的企业类型。<br>仅当企业类型发生变更时传入，未变更则不传（沿用当前类型）。<br>目前仅支持个体工商户（INDIVIDUALBIZ）变更为企业（ENTERPRISE）。</p><p>枚举值：</p><ul><li>INDIVIDUALBIZ： 个体工商户</li><li>ENTERPRISE： 企业</li></ul>
     * @param string $SubOrganizationId <p>被打标企业（目标企业）organization_id<br>当企业调用创建<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成企业认证链接，用户通过链接认证企业，生成的子企业Id.长度须32 位。可通过回调<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>或者接口<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a></p><p>注意：<br><strong>传入时须同时传SubAdminUserId；</strong><br>被打标企业（目标企业）的子企业 ID（organization_id）。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会生成对应的子企业 ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a><br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a><br>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubAdminUserId。</p>
     * @param string $SubAdminUserId <p>被打标企业（目标企业）userId，与 SubOrganizationId 成对传入。<br>企业调用<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateOrganizationAuthUrl/">企业认证链接</a>和<a href="https://qian.tencent.com/developers/companyApis/organizations/CreateBatchOrganizationAuthorizationUrl/">创建企业认证链接-单链接</a>生成认证链接后，用户通过该链接完成企业实名认证，系统会返回对应的子企业操作人ID，也称超管ID。<br>获取方式：<br> ⦁回调：<a href="https://qian.tencent.com/developers/company/callback_types_staffs#%E5%8D%81%E4%B8%80-%E4%BC%81%E4%B8%9A%E5%BC%95%E5%AF%BC%E4%BC%81%E4%B8%9A%E5%AE%9E%E5%90%8D%E8%AE%A4%E8%AF%81%E5%90%8E%E5%9B%9E%E8%B0%83">企业引导企业实名认证后回调</a>  参数为AdminUserId<br> ⦁接口：<a href="https://qian.tencent.com/developers/companyApis/staffs/DescribeOrganizationAuthStatus">查询待认证企业认证状态</a> 参数为AuthRecords[].OperatorUserId</p><p>长度限制： 32 位<br>注意：传入此参数时，须同时传入 SubOrganizationId。</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = new UserInfo();
            $this->Operator->deserialize($param["Operator"]);
        }

        if (array_key_exists("Agent",$param) and $param["Agent"] !== null) {
            $this->Agent = new Agent();
            $this->Agent->deserialize($param["Agent"]);
        }

        if (array_key_exists("BizLicenseResourceId",$param) and $param["BizLicenseResourceId"] !== null) {
            $this->BizLicenseResourceId = $param["BizLicenseResourceId"];
        }

        if (array_key_exists("OrganizationName",$param) and $param["OrganizationName"] !== null) {
            $this->OrganizationName = $param["OrganizationName"];
        }

        if (array_key_exists("Address",$param) and $param["Address"] !== null) {
            $this->Address = $param["Address"];
        }

        if (array_key_exists("LegalName",$param) and $param["LegalName"] !== null) {
            $this->LegalName = $param["LegalName"];
        }

        if (array_key_exists("NewLegalMobile",$param) and $param["NewLegalMobile"] !== null) {
            $this->NewLegalMobile = $param["NewLegalMobile"];
        }

        if (array_key_exists("OrganizationType",$param) and $param["OrganizationType"] !== null) {
            $this->OrganizationType = $param["OrganizationType"];
        }

        if (array_key_exists("SubOrganizationId",$param) and $param["SubOrganizationId"] !== null) {
            $this->SubOrganizationId = $param["SubOrganizationId"];
        }

        if (array_key_exists("SubAdminUserId",$param) and $param["SubAdminUserId"] !== null) {
            $this->SubAdminUserId = $param["SubAdminUserId"];
        }
    }
}

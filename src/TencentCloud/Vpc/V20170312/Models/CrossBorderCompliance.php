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
namespace TencentCloud\Vpc\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 合规化审批单
 *
 * @method string getServiceProvider() 获取<p>服务商，可选值：<code>UNICOM</code>。</p>
 * @method void setServiceProvider(string $ServiceProvider) 设置<p>服务商，可选值：<code>UNICOM</code>。</p>
 * @method integer getComplianceId() 获取<p>合规化审批单<code>ID</code>。</p>
 * @method void setComplianceId(integer $ComplianceId) 设置<p>合规化审批单<code>ID</code>。</p>
 * @method string getCompany() 获取<p>公司全称。</p>
 * @method void setCompany(string $Company) 设置<p>公司全称。</p>
 * @method string getUniformSocialCreditCode() 获取<p>统一社会信用代码。</p>
 * @method void setUniformSocialCreditCode(string $UniformSocialCreditCode) 设置<p>统一社会信用代码。</p>
 * @method string getLegalPerson() 获取<p>法定代表人。</p>
 * @method void setLegalPerson(string $LegalPerson) 设置<p>法定代表人。</p>
 * @method string getIssuingAuthority() 获取<p>发证机关。</p>
 * @method void setIssuingAuthority(string $IssuingAuthority) 设置<p>发证机关。</p>
 * @method string getBusinessLicense() 获取<p>营业执照。</p>
 * @method void setBusinessLicense(string $BusinessLicense) 设置<p>营业执照。</p>
 * @method string getBusinessAddress() 获取<p>营业执照住所。</p>
 * @method void setBusinessAddress(string $BusinessAddress) 设置<p>营业执照住所。</p>
 * @method integer getPostCode() 获取<p>邮编。</p>
 * @method void setPostCode(integer $PostCode) 设置<p>邮编。</p>
 * @method string getManager() 获取<p>经办人。</p>
 * @method void setManager(string $Manager) 设置<p>经办人。</p>
 * @method string getManagerId() 获取<p>经办人身份证号。</p>
 * @method void setManagerId(string $ManagerId) 设置<p>经办人身份证号。</p>
 * @method string getManagerIdCard() 获取<p>经办人身份证。</p>
 * @method void setManagerIdCard(string $ManagerIdCard) 设置<p>经办人身份证。</p>
 * @method string getManagerAddress() 获取<p>经办人身份证地址。</p>
 * @method void setManagerAddress(string $ManagerAddress) 设置<p>经办人身份证地址。</p>
 * @method string getManagerTelephone() 获取<p>经办人联系电话。</p>
 * @method void setManagerTelephone(string $ManagerTelephone) 设置<p>经办人联系电话。</p>
 * @method string getEmail() 获取<p>电子邮箱。</p>
 * @method void setEmail(string $Email) 设置<p>电子邮箱。</p>
 * @method string getServiceHandlingForm() 获取<p>服务受理单。</p>
 * @method void setServiceHandlingForm(string $ServiceHandlingForm) 设置<p>服务受理单。</p>
 * @method string getAuthorizationLetter() 获取<p>授权函。</p>
 * @method void setAuthorizationLetter(string $AuthorizationLetter) 设置<p>授权函。</p>
 * @method string getSafetyCommitment() 获取<p>信息安全承诺书。</p>
 * @method void setSafetyCommitment(string $SafetyCommitment) 设置<p>信息安全承诺书。</p>
 * @method string getServiceStartDate() 获取<p>服务开始时间。</p>
 * @method void setServiceStartDate(string $ServiceStartDate) 设置<p>服务开始时间。</p>
 * @method string getServiceEndDate() 获取<p>服务截止时间。</p>
 * @method void setServiceEndDate(string $ServiceEndDate) 设置<p>服务截止时间。</p>
 * @method string getState() 获取<p>状态。待审批：<code>PENDING</code>，已通过：<code>APPROVED</code>，已拒绝：<code>DENY</code>。</p>
 * @method void setState(string $State) 设置<p>状态。待审批：<code>PENDING</code>，已通过：<code>APPROVED</code>，已拒绝：<code>DENY</code>。</p>
 * @method string getCreatedTime() 获取<p>审批单创建时间。</p>
 * @method void setCreatedTime(string $CreatedTime) 设置<p>审批单创建时间。</p>
 * @method string getLegalPersonId() 获取<p>法定代表人身份证号。</p>
 * @method void setLegalPersonId(string $LegalPersonId) 设置<p>法定代表人身份证号。</p>
 * @method string getLegalPersonIdCard() 获取<p>法定代表人身份证。</p>
 * @method void setLegalPersonIdCard(string $LegalPersonIdCard) 设置<p>法定代表人身份证。</p>
 * @method boolean getWhiteListFlag() 获取<p>白名单开关是否开启</p>
 * @method void setWhiteListFlag(boolean $WhiteListFlag) 设置<p>白名单开关是否开启</p>
 * @method string getAccountType() 获取<p>账户类型</p><p>枚举值：</p><ul><li>DOMESTIC： 国内站</li><li>INTERNATIONAL： 国际站</li></ul>
 * @method void setAccountType(string $AccountType) 设置<p>账户类型</p><p>枚举值：</p><ul><li>DOMESTIC： 国内站</li><li>INTERNATIONAL： 国际站</li></ul>
 */
class CrossBorderCompliance extends AbstractModel
{
    /**
     * @var string <p>服务商，可选值：<code>UNICOM</code>。</p>
     */
    public $ServiceProvider;

    /**
     * @var integer <p>合规化审批单<code>ID</code>。</p>
     */
    public $ComplianceId;

    /**
     * @var string <p>公司全称。</p>
     */
    public $Company;

    /**
     * @var string <p>统一社会信用代码。</p>
     */
    public $UniformSocialCreditCode;

    /**
     * @var string <p>法定代表人。</p>
     */
    public $LegalPerson;

    /**
     * @var string <p>发证机关。</p>
     */
    public $IssuingAuthority;

    /**
     * @var string <p>营业执照。</p>
     */
    public $BusinessLicense;

    /**
     * @var string <p>营业执照住所。</p>
     */
    public $BusinessAddress;

    /**
     * @var integer <p>邮编。</p>
     */
    public $PostCode;

    /**
     * @var string <p>经办人。</p>
     */
    public $Manager;

    /**
     * @var string <p>经办人身份证号。</p>
     */
    public $ManagerId;

    /**
     * @var string <p>经办人身份证。</p>
     */
    public $ManagerIdCard;

    /**
     * @var string <p>经办人身份证地址。</p>
     */
    public $ManagerAddress;

    /**
     * @var string <p>经办人联系电话。</p>
     */
    public $ManagerTelephone;

    /**
     * @var string <p>电子邮箱。</p>
     */
    public $Email;

    /**
     * @var string <p>服务受理单。</p>
     */
    public $ServiceHandlingForm;

    /**
     * @var string <p>授权函。</p>
     */
    public $AuthorizationLetter;

    /**
     * @var string <p>信息安全承诺书。</p>
     */
    public $SafetyCommitment;

    /**
     * @var string <p>服务开始时间。</p>
     */
    public $ServiceStartDate;

    /**
     * @var string <p>服务截止时间。</p>
     */
    public $ServiceEndDate;

    /**
     * @var string <p>状态。待审批：<code>PENDING</code>，已通过：<code>APPROVED</code>，已拒绝：<code>DENY</code>。</p>
     */
    public $State;

    /**
     * @var string <p>审批单创建时间。</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>法定代表人身份证号。</p>
     */
    public $LegalPersonId;

    /**
     * @var string <p>法定代表人身份证。</p>
     */
    public $LegalPersonIdCard;

    /**
     * @var boolean <p>白名单开关是否开启</p>
     */
    public $WhiteListFlag;

    /**
     * @var string <p>账户类型</p><p>枚举值：</p><ul><li>DOMESTIC： 国内站</li><li>INTERNATIONAL： 国际站</li></ul>
     */
    public $AccountType;

    /**
     * @param string $ServiceProvider <p>服务商，可选值：<code>UNICOM</code>。</p>
     * @param integer $ComplianceId <p>合规化审批单<code>ID</code>。</p>
     * @param string $Company <p>公司全称。</p>
     * @param string $UniformSocialCreditCode <p>统一社会信用代码。</p>
     * @param string $LegalPerson <p>法定代表人。</p>
     * @param string $IssuingAuthority <p>发证机关。</p>
     * @param string $BusinessLicense <p>营业执照。</p>
     * @param string $BusinessAddress <p>营业执照住所。</p>
     * @param integer $PostCode <p>邮编。</p>
     * @param string $Manager <p>经办人。</p>
     * @param string $ManagerId <p>经办人身份证号。</p>
     * @param string $ManagerIdCard <p>经办人身份证。</p>
     * @param string $ManagerAddress <p>经办人身份证地址。</p>
     * @param string $ManagerTelephone <p>经办人联系电话。</p>
     * @param string $Email <p>电子邮箱。</p>
     * @param string $ServiceHandlingForm <p>服务受理单。</p>
     * @param string $AuthorizationLetter <p>授权函。</p>
     * @param string $SafetyCommitment <p>信息安全承诺书。</p>
     * @param string $ServiceStartDate <p>服务开始时间。</p>
     * @param string $ServiceEndDate <p>服务截止时间。</p>
     * @param string $State <p>状态。待审批：<code>PENDING</code>，已通过：<code>APPROVED</code>，已拒绝：<code>DENY</code>。</p>
     * @param string $CreatedTime <p>审批单创建时间。</p>
     * @param string $LegalPersonId <p>法定代表人身份证号。</p>
     * @param string $LegalPersonIdCard <p>法定代表人身份证。</p>
     * @param boolean $WhiteListFlag <p>白名单开关是否开启</p>
     * @param string $AccountType <p>账户类型</p><p>枚举值：</p><ul><li>DOMESTIC： 国内站</li><li>INTERNATIONAL： 国际站</li></ul>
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
        if (array_key_exists("ServiceProvider",$param) and $param["ServiceProvider"] !== null) {
            $this->ServiceProvider = $param["ServiceProvider"];
        }

        if (array_key_exists("ComplianceId",$param) and $param["ComplianceId"] !== null) {
            $this->ComplianceId = $param["ComplianceId"];
        }

        if (array_key_exists("Company",$param) and $param["Company"] !== null) {
            $this->Company = $param["Company"];
        }

        if (array_key_exists("UniformSocialCreditCode",$param) and $param["UniformSocialCreditCode"] !== null) {
            $this->UniformSocialCreditCode = $param["UniformSocialCreditCode"];
        }

        if (array_key_exists("LegalPerson",$param) and $param["LegalPerson"] !== null) {
            $this->LegalPerson = $param["LegalPerson"];
        }

        if (array_key_exists("IssuingAuthority",$param) and $param["IssuingAuthority"] !== null) {
            $this->IssuingAuthority = $param["IssuingAuthority"];
        }

        if (array_key_exists("BusinessLicense",$param) and $param["BusinessLicense"] !== null) {
            $this->BusinessLicense = $param["BusinessLicense"];
        }

        if (array_key_exists("BusinessAddress",$param) and $param["BusinessAddress"] !== null) {
            $this->BusinessAddress = $param["BusinessAddress"];
        }

        if (array_key_exists("PostCode",$param) and $param["PostCode"] !== null) {
            $this->PostCode = $param["PostCode"];
        }

        if (array_key_exists("Manager",$param) and $param["Manager"] !== null) {
            $this->Manager = $param["Manager"];
        }

        if (array_key_exists("ManagerId",$param) and $param["ManagerId"] !== null) {
            $this->ManagerId = $param["ManagerId"];
        }

        if (array_key_exists("ManagerIdCard",$param) and $param["ManagerIdCard"] !== null) {
            $this->ManagerIdCard = $param["ManagerIdCard"];
        }

        if (array_key_exists("ManagerAddress",$param) and $param["ManagerAddress"] !== null) {
            $this->ManagerAddress = $param["ManagerAddress"];
        }

        if (array_key_exists("ManagerTelephone",$param) and $param["ManagerTelephone"] !== null) {
            $this->ManagerTelephone = $param["ManagerTelephone"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
        }

        if (array_key_exists("ServiceHandlingForm",$param) and $param["ServiceHandlingForm"] !== null) {
            $this->ServiceHandlingForm = $param["ServiceHandlingForm"];
        }

        if (array_key_exists("AuthorizationLetter",$param) and $param["AuthorizationLetter"] !== null) {
            $this->AuthorizationLetter = $param["AuthorizationLetter"];
        }

        if (array_key_exists("SafetyCommitment",$param) and $param["SafetyCommitment"] !== null) {
            $this->SafetyCommitment = $param["SafetyCommitment"];
        }

        if (array_key_exists("ServiceStartDate",$param) and $param["ServiceStartDate"] !== null) {
            $this->ServiceStartDate = $param["ServiceStartDate"];
        }

        if (array_key_exists("ServiceEndDate",$param) and $param["ServiceEndDate"] !== null) {
            $this->ServiceEndDate = $param["ServiceEndDate"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("LegalPersonId",$param) and $param["LegalPersonId"] !== null) {
            $this->LegalPersonId = $param["LegalPersonId"];
        }

        if (array_key_exists("LegalPersonIdCard",$param) and $param["LegalPersonIdCard"] !== null) {
            $this->LegalPersonIdCard = $param["LegalPersonIdCard"];
        }

        if (array_key_exists("WhiteListFlag",$param) and $param["WhiteListFlag"] !== null) {
            $this->WhiteListFlag = $param["WhiteListFlag"];
        }

        if (array_key_exists("AccountType",$param) and $param["AccountType"] !== null) {
            $this->AccountType = $param["AccountType"];
        }
    }
}

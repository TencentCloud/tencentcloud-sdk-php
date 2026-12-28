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
 * DescribeCrossBorderCompliance请求参数结构体
 *
 * @method string getServiceProvider() 获取<p>（精确匹配）服务商，可选值：<code>UNICOM</code>。</p>
 * @method void setServiceProvider(string $ServiceProvider) 设置<p>（精确匹配）服务商，可选值：<code>UNICOM</code>。</p>
 * @method integer getComplianceId() 获取<p>（精确匹配）合规化审批单<code>ID</code>。</p>
 * @method void setComplianceId(integer $ComplianceId) 设置<p>（精确匹配）合规化审批单<code>ID</code>。</p>
 * @method string getCompany() 获取<p>（模糊查询）公司名称。</p>
 * @method void setCompany(string $Company) 设置<p>（模糊查询）公司名称。</p>
 * @method string getUniformSocialCreditCode() 获取<p>（精确匹配）统一社会信用代码。</p>
 * @method void setUniformSocialCreditCode(string $UniformSocialCreditCode) 设置<p>（精确匹配）统一社会信用代码。</p>
 * @method string getLegalPerson() 获取<p>（模糊查询）法定代表人。</p>
 * @method void setLegalPerson(string $LegalPerson) 设置<p>（模糊查询）法定代表人。</p>
 * @method string getLegalPersonId() 获取<p>（精确查询）法人身份证号。</p>
 * @method void setLegalPersonId(string $LegalPersonId) 设置<p>（精确查询）法人身份证号。</p>
 * @method string getIssuingAuthority() 获取<p>（模糊查询）发证机关。</p>
 * @method void setIssuingAuthority(string $IssuingAuthority) 设置<p>（模糊查询）发证机关。</p>
 * @method string getBusinessAddress() 获取<p>（模糊查询）营业执照住所。</p>
 * @method void setBusinessAddress(string $BusinessAddress) 设置<p>（模糊查询）营业执照住所。</p>
 * @method integer getPostCode() 获取<p>（精确匹配）邮编。</p>
 * @method void setPostCode(integer $PostCode) 设置<p>（精确匹配）邮编。</p>
 * @method string getManager() 获取<p>（模糊查询）经办人。</p>
 * @method void setManager(string $Manager) 设置<p>（模糊查询）经办人。</p>
 * @method string getManagerId() 获取<p>（精确查询）经办人身份证号。</p>
 * @method void setManagerId(string $ManagerId) 设置<p>（精确查询）经办人身份证号。</p>
 * @method string getManagerAddress() 获取<p>（模糊查询）经办人身份证地址。</p>
 * @method void setManagerAddress(string $ManagerAddress) 设置<p>（模糊查询）经办人身份证地址。</p>
 * @method string getManagerTelephone() 获取<p>（精确匹配）经办人联系电话。</p>
 * @method void setManagerTelephone(string $ManagerTelephone) 设置<p>（精确匹配）经办人联系电话。</p>
 * @method string getEmail() 获取<p>（精确匹配）电子邮箱。</p>
 * @method void setEmail(string $Email) 设置<p>（精确匹配）电子邮箱。</p>
 * @method string getServiceStartDate() 获取<p>（精确匹配）服务开始日期，如：<code>2020-07-28</code>。</p>
 * @method void setServiceStartDate(string $ServiceStartDate) 设置<p>（精确匹配）服务开始日期，如：<code>2020-07-28</code>。</p>
 * @method string getServiceEndDate() 获取<p>（精确匹配）服务结束日期，如：<code>2021-07-28</code>。</p>
 * @method void setServiceEndDate(string $ServiceEndDate) 设置<p>（精确匹配）服务结束日期，如：<code>2021-07-28</code>。</p>
 * @method string getState() 获取<p>（精确匹配）状态。待审批：<code>PENDING</code>，通过：<code>APPROVED</code>，拒绝：<code>DENY</code>。</p>
 * @method void setState(string $State) 设置<p>（精确匹配）状态。待审批：<code>PENDING</code>，通过：<code>APPROVED</code>，拒绝：<code>DENY</code>。</p>
 * @method integer getOffset() 获取<p>偏移量</p>
 * @method void setOffset(integer $Offset) 设置<p>偏移量</p>
 * @method integer getLimit() 获取<p>返回数量</p>
 * @method void setLimit(integer $Limit) 设置<p>返回数量</p>
 */
class DescribeCrossBorderComplianceRequest extends AbstractModel
{
    /**
     * @var string <p>（精确匹配）服务商，可选值：<code>UNICOM</code>。</p>
     */
    public $ServiceProvider;

    /**
     * @var integer <p>（精确匹配）合规化审批单<code>ID</code>。</p>
     */
    public $ComplianceId;

    /**
     * @var string <p>（模糊查询）公司名称。</p>
     */
    public $Company;

    /**
     * @var string <p>（精确匹配）统一社会信用代码。</p>
     */
    public $UniformSocialCreditCode;

    /**
     * @var string <p>（模糊查询）法定代表人。</p>
     */
    public $LegalPerson;

    /**
     * @var string <p>（精确查询）法人身份证号。</p>
     */
    public $LegalPersonId;

    /**
     * @var string <p>（模糊查询）发证机关。</p>
     */
    public $IssuingAuthority;

    /**
     * @var string <p>（模糊查询）营业执照住所。</p>
     */
    public $BusinessAddress;

    /**
     * @var integer <p>（精确匹配）邮编。</p>
     */
    public $PostCode;

    /**
     * @var string <p>（模糊查询）经办人。</p>
     */
    public $Manager;

    /**
     * @var string <p>（精确查询）经办人身份证号。</p>
     */
    public $ManagerId;

    /**
     * @var string <p>（模糊查询）经办人身份证地址。</p>
     */
    public $ManagerAddress;

    /**
     * @var string <p>（精确匹配）经办人联系电话。</p>
     */
    public $ManagerTelephone;

    /**
     * @var string <p>（精确匹配）电子邮箱。</p>
     */
    public $Email;

    /**
     * @var string <p>（精确匹配）服务开始日期，如：<code>2020-07-28</code>。</p>
     */
    public $ServiceStartDate;

    /**
     * @var string <p>（精确匹配）服务结束日期，如：<code>2021-07-28</code>。</p>
     */
    public $ServiceEndDate;

    /**
     * @var string <p>（精确匹配）状态。待审批：<code>PENDING</code>，通过：<code>APPROVED</code>，拒绝：<code>DENY</code>。</p>
     */
    public $State;

    /**
     * @var integer <p>偏移量</p>
     */
    public $Offset;

    /**
     * @var integer <p>返回数量</p>
     */
    public $Limit;

    /**
     * @param string $ServiceProvider <p>（精确匹配）服务商，可选值：<code>UNICOM</code>。</p>
     * @param integer $ComplianceId <p>（精确匹配）合规化审批单<code>ID</code>。</p>
     * @param string $Company <p>（模糊查询）公司名称。</p>
     * @param string $UniformSocialCreditCode <p>（精确匹配）统一社会信用代码。</p>
     * @param string $LegalPerson <p>（模糊查询）法定代表人。</p>
     * @param string $LegalPersonId <p>（精确查询）法人身份证号。</p>
     * @param string $IssuingAuthority <p>（模糊查询）发证机关。</p>
     * @param string $BusinessAddress <p>（模糊查询）营业执照住所。</p>
     * @param integer $PostCode <p>（精确匹配）邮编。</p>
     * @param string $Manager <p>（模糊查询）经办人。</p>
     * @param string $ManagerId <p>（精确查询）经办人身份证号。</p>
     * @param string $ManagerAddress <p>（模糊查询）经办人身份证地址。</p>
     * @param string $ManagerTelephone <p>（精确匹配）经办人联系电话。</p>
     * @param string $Email <p>（精确匹配）电子邮箱。</p>
     * @param string $ServiceStartDate <p>（精确匹配）服务开始日期，如：<code>2020-07-28</code>。</p>
     * @param string $ServiceEndDate <p>（精确匹配）服务结束日期，如：<code>2021-07-28</code>。</p>
     * @param string $State <p>（精确匹配）状态。待审批：<code>PENDING</code>，通过：<code>APPROVED</code>，拒绝：<code>DENY</code>。</p>
     * @param integer $Offset <p>偏移量</p>
     * @param integer $Limit <p>返回数量</p>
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

        if (array_key_exists("LegalPersonId",$param) and $param["LegalPersonId"] !== null) {
            $this->LegalPersonId = $param["LegalPersonId"];
        }

        if (array_key_exists("IssuingAuthority",$param) and $param["IssuingAuthority"] !== null) {
            $this->IssuingAuthority = $param["IssuingAuthority"];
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

        if (array_key_exists("ManagerAddress",$param) and $param["ManagerAddress"] !== null) {
            $this->ManagerAddress = $param["ManagerAddress"];
        }

        if (array_key_exists("ManagerTelephone",$param) and $param["ManagerTelephone"] !== null) {
            $this->ManagerTelephone = $param["ManagerTelephone"];
        }

        if (array_key_exists("Email",$param) and $param["Email"] !== null) {
            $this->Email = $param["Email"];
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

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }
    }
}

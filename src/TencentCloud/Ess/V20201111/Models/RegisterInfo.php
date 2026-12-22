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
 * 创建合同，若对方签署人的企业信息还未在腾讯电子签注册。则在进行引导企业注册时控制企业填写的信息。
具体可查看[视频](https://qian.tencent.com/developers/video/?menu=scene&id=6)
 *
 * @method string getLegalName() 获取<p>法人姓名</p>
 * @method void setLegalName(string $LegalName) 设置<p>法人姓名</p>
 * @method string getUscc() 获取<p>社会统一信用代码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUscc(string $Uscc) 设置<p>社会统一信用代码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUnifiedSocialCreditCode() 获取<p>社会统一信用代码</p>
 * @method void setUnifiedSocialCreditCode(string $UnifiedSocialCreditCode) 设置<p>社会统一信用代码</p>
 * @method string getOrganizationAddress() 获取<p>组织机构企业注册地址。 请确认该企业注册地址与企业营业执照中注册的地址一致。</p>
 * @method void setOrganizationAddress(string $OrganizationAddress) 设置<p>组织机构企业注册地址。 请确认该企业注册地址与企业营业执照中注册的地址一致。</p>
 * @method array getAuthorizationTypes() 获取<p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
 * @method void setAuthorizationTypes(array $AuthorizationTypes) 设置<p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
 * @method integer getAuthorizationType() 获取<p>指定企业认证的授权方式:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
 * @method void setAuthorizationType(integer $AuthorizationType) 设置<p>指定企业认证的授权方式:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
 * @method array getAuthorizationMethods() 获取<p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>1</strong>: 上传营业执照</li><li><strong>2</strong>: 腾讯云快速认证</li><li><strong>3</strong>: 腾讯商户号授权<font color="red">（仅支持小程序端）</font></li></ul>
 * @method void setAuthorizationMethods(array $AuthorizationMethods) 设置<p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>1</strong>: 上传营业执照</li><li><strong>2</strong>: 腾讯云快速认证</li><li><strong>3</strong>: 腾讯商户号授权<font color="red">（仅支持小程序端）</font></li></ul>
 * @method string getOrganizationIdCardType() 获取<p>企业证照类型：</p><p>USCC :(默认)工商组织营业执照<br>PRACTICELICENSEOFMEDICALINSTITUTION :医疗机构执业许可证<br>CLINICFILLINGCERTIFICATE:诊所备案证</p>
 * @method void setOrganizationIdCardType(string $OrganizationIdCardType) 设置<p>企业证照类型：</p><p>USCC :(默认)工商组织营业执照<br>PRACTICELICENSEOFMEDICALINSTITUTION :医疗机构执业许可证<br>CLINICFILLINGCERTIFICATE:诊所备案证</p>
 * @method RegisterInfoOption getRegisterInfoOption() 获取<p>企业创建时候的个性化参数。<br>其中，包括一下内容：<br>LegalNameSame  是否可以编辑法人。<br>UnifiedSocialCreditCodeSame  是否可以编辑证件号码。<br>OrganizationIdCardTypeSame  是否可以更改证照类型。</p>
 * @method void setRegisterInfoOption(RegisterInfoOption $RegisterInfoOption) 设置<p>企业创建时候的个性化参数。<br>其中，包括一下内容：<br>LegalNameSame  是否可以编辑法人。<br>UnifiedSocialCreditCodeSame  是否可以编辑证件号码。<br>OrganizationIdCardTypeSame  是否可以更改证照类型。</p>
 * @method array getAdminVerifyTypes() 获取<p>指定企业认证时超管（经办人）的实名认证方式，支持多选:<br>注： 数组的第一位表示默认认证方式，如果失败会让用户选择设置的认证方式</p><p><img src="https://qcloudimg.tencent-cloud.cn/raw/afd9aae15cbb94f9e6096f2080d4c403.png" alt="image"></p><p>枚举值：</p><ul><li>1： 人脸认证</li><li>11：  微信授权认证（仅微信小程序端支持）</li><li>3： 运营商三要素，需到运营商处比对手机号实名信息（名字、手机号、证件号）校验一致才能成功进行实名认证。（如果是港澳台客户，不支持该参数）</li></ul>
 * @method void setAdminVerifyTypes(array $AdminVerifyTypes) 设置<p>指定企业认证时超管（经办人）的实名认证方式，支持多选:<br>注： 数组的第一位表示默认认证方式，如果失败会让用户选择设置的认证方式</p><p><img src="https://qcloudimg.tencent-cloud.cn/raw/afd9aae15cbb94f9e6096f2080d4c403.png" alt="image"></p><p>枚举值：</p><ul><li>1： 人脸认证</li><li>11：  微信授权认证（仅微信小程序端支持）</li><li>3： 运营商三要素，需到运营商处比对手机号实名信息（名字、手机号、证件号）校验一致才能成功进行实名认证。（如果是港澳台客户，不支持该参数）</li></ul>
 */
class RegisterInfo extends AbstractModel
{
    /**
     * @var string <p>法人姓名</p>
     */
    public $LegalName;

    /**
     * @var string <p>社会统一信用代码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @deprecated
     */
    public $Uscc;

    /**
     * @var string <p>社会统一信用代码</p>
     */
    public $UnifiedSocialCreditCode;

    /**
     * @var string <p>组织机构企业注册地址。 请确认该企业注册地址与企业营业执照中注册的地址一致。</p>
     */
    public $OrganizationAddress;

    /**
     * @var array <p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
     */
    public $AuthorizationTypes;

    /**
     * @var integer <p>指定企业认证的授权方式:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
     * @deprecated
     */
    public $AuthorizationType;

    /**
     * @var array <p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>1</strong>: 上传营业执照</li><li><strong>2</strong>: 腾讯云快速认证</li><li><strong>3</strong>: 腾讯商户号授权<font color="red">（仅支持小程序端）</font></li></ul>
     */
    public $AuthorizationMethods;

    /**
     * @var string <p>企业证照类型：</p><p>USCC :(默认)工商组织营业执照<br>PRACTICELICENSEOFMEDICALINSTITUTION :医疗机构执业许可证<br>CLINICFILLINGCERTIFICATE:诊所备案证</p>
     */
    public $OrganizationIdCardType;

    /**
     * @var RegisterInfoOption <p>企业创建时候的个性化参数。<br>其中，包括一下内容：<br>LegalNameSame  是否可以编辑法人。<br>UnifiedSocialCreditCodeSame  是否可以编辑证件号码。<br>OrganizationIdCardTypeSame  是否可以更改证照类型。</p>
     */
    public $RegisterInfoOption;

    /**
     * @var array <p>指定企业认证时超管（经办人）的实名认证方式，支持多选:<br>注： 数组的第一位表示默认认证方式，如果失败会让用户选择设置的认证方式</p><p><img src="https://qcloudimg.tencent-cloud.cn/raw/afd9aae15cbb94f9e6096f2080d4c403.png" alt="image"></p><p>枚举值：</p><ul><li>1： 人脸认证</li><li>11：  微信授权认证（仅微信小程序端支持）</li><li>3： 运营商三要素，需到运营商处比对手机号实名信息（名字、手机号、证件号）校验一致才能成功进行实名认证。（如果是港澳台客户，不支持该参数）</li></ul>
     */
    public $AdminVerifyTypes;

    /**
     * @param string $LegalName <p>法人姓名</p>
     * @param string $Uscc <p>社会统一信用代码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UnifiedSocialCreditCode <p>社会统一信用代码</p>
     * @param string $OrganizationAddress <p>组织机构企业注册地址。 请确认该企业注册地址与企业营业执照中注册的地址一致。</p>
     * @param array $AuthorizationTypes <p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
     * @param integer $AuthorizationType <p>指定企业认证的授权方式:</p><ul><li><strong>2</strong>: 法人授权方式</li><li><strong>5</strong>: 授权书+对公打款方式</li></ul>
     * @param array $AuthorizationMethods <p>指定企业认证的授权方式 支持多选:</p><ul><li><strong>1</strong>: 上传营业执照</li><li><strong>2</strong>: 腾讯云快速认证</li><li><strong>3</strong>: 腾讯商户号授权<font color="red">（仅支持小程序端）</font></li></ul>
     * @param string $OrganizationIdCardType <p>企业证照类型：</p><p>USCC :(默认)工商组织营业执照<br>PRACTICELICENSEOFMEDICALINSTITUTION :医疗机构执业许可证<br>CLINICFILLINGCERTIFICATE:诊所备案证</p>
     * @param RegisterInfoOption $RegisterInfoOption <p>企业创建时候的个性化参数。<br>其中，包括一下内容：<br>LegalNameSame  是否可以编辑法人。<br>UnifiedSocialCreditCodeSame  是否可以编辑证件号码。<br>OrganizationIdCardTypeSame  是否可以更改证照类型。</p>
     * @param array $AdminVerifyTypes <p>指定企业认证时超管（经办人）的实名认证方式，支持多选:<br>注： 数组的第一位表示默认认证方式，如果失败会让用户选择设置的认证方式</p><p><img src="https://qcloudimg.tencent-cloud.cn/raw/afd9aae15cbb94f9e6096f2080d4c403.png" alt="image"></p><p>枚举值：</p><ul><li>1： 人脸认证</li><li>11：  微信授权认证（仅微信小程序端支持）</li><li>3： 运营商三要素，需到运营商处比对手机号实名信息（名字、手机号、证件号）校验一致才能成功进行实名认证。（如果是港澳台客户，不支持该参数）</li></ul>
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
        if (array_key_exists("LegalName",$param) and $param["LegalName"] !== null) {
            $this->LegalName = $param["LegalName"];
        }

        if (array_key_exists("Uscc",$param) and $param["Uscc"] !== null) {
            $this->Uscc = $param["Uscc"];
        }

        if (array_key_exists("UnifiedSocialCreditCode",$param) and $param["UnifiedSocialCreditCode"] !== null) {
            $this->UnifiedSocialCreditCode = $param["UnifiedSocialCreditCode"];
        }

        if (array_key_exists("OrganizationAddress",$param) and $param["OrganizationAddress"] !== null) {
            $this->OrganizationAddress = $param["OrganizationAddress"];
        }

        if (array_key_exists("AuthorizationTypes",$param) and $param["AuthorizationTypes"] !== null) {
            $this->AuthorizationTypes = $param["AuthorizationTypes"];
        }

        if (array_key_exists("AuthorizationType",$param) and $param["AuthorizationType"] !== null) {
            $this->AuthorizationType = $param["AuthorizationType"];
        }

        if (array_key_exists("AuthorizationMethods",$param) and $param["AuthorizationMethods"] !== null) {
            $this->AuthorizationMethods = $param["AuthorizationMethods"];
        }

        if (array_key_exists("OrganizationIdCardType",$param) and $param["OrganizationIdCardType"] !== null) {
            $this->OrganizationIdCardType = $param["OrganizationIdCardType"];
        }

        if (array_key_exists("RegisterInfoOption",$param) and $param["RegisterInfoOption"] !== null) {
            $this->RegisterInfoOption = new RegisterInfoOption();
            $this->RegisterInfoOption->deserialize($param["RegisterInfoOption"]);
        }

        if (array_key_exists("AdminVerifyTypes",$param) and $param["AdminVerifyTypes"] !== null) {
            $this->AdminVerifyTypes = $param["AdminVerifyTypes"];
        }
    }
}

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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ListTags出参中标签条目
 *
 * @method string getTagId() 获取标签主键ID
 * @method void setTagId(string $TagId) 设置标签主键ID
 * @method string getTagName() 获取标签名称
 * @method void setTagName(string $TagName) 设置标签名称
 * @method string getDescription() 获取标签描述
 * @method void setDescription(string $Description) 设置标签描述
 * @method string getWorkspaceId() 获取工作空间：all-跨工作空间，其他值-工作空间隔离
 * @method void setWorkspaceId(string $WorkspaceId) 设置工作空间：all-跨工作空间，其他值-工作空间隔离
 * @method integer getControl() 获取管控状态；枚举值：1-UNCONTROLLED:未管控，2-SYSTEM_CONTROLLED:系统定义已管控，3-CUSTOMER_CONTROLLED:用户自定义已管控
 * @method void setControl(integer $Control) 设置管控状态；枚举值：1-UNCONTROLLED:未管控，2-SYSTEM_CONTROLLED:系统定义已管控，3-CUSTOMER_CONTROLLED:用户自定义已管控
 * @method string getCreateUserUin() 获取创建人腾讯云子账号UIN
 * @method void setCreateUserUin(string $CreateUserUin) 设置创建人腾讯云子账号UIN
 * @method string getUpdateUserUin() 获取最后修改人腾讯云子账号UIN
 * @method void setUpdateUserUin(string $UpdateUserUin) 设置最后修改人腾讯云子账号UIN
 * @method string getCreateTime() 获取创建时间（毫秒时间戳）
 * @method void setCreateTime(string $CreateTime) 设置创建时间（毫秒时间戳）
 * @method string getModifyTime() 获取更新时间（毫秒时间戳）
 * @method void setModifyTime(string $ModifyTime) 设置更新时间（毫秒时间戳）
 * @method array getTagValues() 获取标签值列表；TagType=4（脱敏标签）时可为空
 * @method void setTagValues(array $TagValues) 设置标签值列表；TagType=4（脱敏标签）时可为空
 * @method integer getType() 获取标签类型；枚举值：1-GOVERNANCE_LABEL:治理标签，2-CUSTOM_LABEL:自定义标签，3-PROPERTY_LABEL:属性标签，4-DESENSITIZATION_LABEL:脱敏标签
 * @method void setType(integer $Type) 设置标签类型；枚举值：1-GOVERNANCE_LABEL:治理标签，2-CUSTOM_LABEL:自定义标签，3-PROPERTY_LABEL:属性标签，4-DESENSITIZATION_LABEL:脱敏标签
 * @method integer getSourceType() 获取标签来源类型：1-系统，2-自定义
 * @method void setSourceType(integer $SourceType) 设置标签来源类型：1-系统，2-自定义
 * @method array getSecurityTypes() 获取安全规范类型（仅Type=4有效）；枚举值：PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA
 * @method void setSecurityTypes(array $SecurityTypes) 设置安全规范类型（仅Type=4有效）；枚举值：PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA
 * @method TagMaskPolicyBrief getMaskPolicy() 获取关联的脱敏策略简要信息（仅Type=4时回填）
 * @method void setMaskPolicy(TagMaskPolicyBrief $MaskPolicy) 设置关联的脱敏策略简要信息（仅Type=4时回填）
 * @method boolean getIsDeleted() 获取是否已软删进回收站（v3.5 新增）；ListTags 恒返回 false（回收站不通过 OpenAPI 暴露）
 * @method void setIsDeleted(boolean $IsDeleted) 设置是否已软删进回收站（v3.5 新增）；ListTags 恒返回 false（回收站不通过 OpenAPI 暴露）
 * @method string getDeletedBy() 获取删除人 UIN（仅 IsDeleted=true 时有值）
 * @method void setDeletedBy(string $DeletedBy) 设置删除人 UIN（仅 IsDeleted=true 时有值）
 * @method string getDeletedTime() 获取删除时间（13 位毫秒时间戳，仅 IsDeleted=true 时有值；0 表示未知）
 * @method void setDeletedTime(string $DeletedTime) 设置删除时间（13 位毫秒时间戳，仅 IsDeleted=true 时有值；0 表示未知）
 */
class TagItem extends AbstractModel
{
    /**
     * @var string 标签主键ID
     */
    public $TagId;

    /**
     * @var string 标签名称
     */
    public $TagName;

    /**
     * @var string 标签描述
     */
    public $Description;

    /**
     * @var string 工作空间：all-跨工作空间，其他值-工作空间隔离
     */
    public $WorkspaceId;

    /**
     * @var integer 管控状态；枚举值：1-UNCONTROLLED:未管控，2-SYSTEM_CONTROLLED:系统定义已管控，3-CUSTOMER_CONTROLLED:用户自定义已管控
     */
    public $Control;

    /**
     * @var string 创建人腾讯云子账号UIN
     */
    public $CreateUserUin;

    /**
     * @var string 最后修改人腾讯云子账号UIN
     */
    public $UpdateUserUin;

    /**
     * @var string 创建时间（毫秒时间戳）
     */
    public $CreateTime;

    /**
     * @var string 更新时间（毫秒时间戳）
     */
    public $ModifyTime;

    /**
     * @var array 标签值列表；TagType=4（脱敏标签）时可为空
     */
    public $TagValues;

    /**
     * @var integer 标签类型；枚举值：1-GOVERNANCE_LABEL:治理标签，2-CUSTOM_LABEL:自定义标签，3-PROPERTY_LABEL:属性标签，4-DESENSITIZATION_LABEL:脱敏标签
     */
    public $Type;

    /**
     * @var integer 标签来源类型：1-系统，2-自定义
     */
    public $SourceType;

    /**
     * @var array 安全规范类型（仅Type=4有效）；枚举值：PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA
     */
    public $SecurityTypes;

    /**
     * @var TagMaskPolicyBrief 关联的脱敏策略简要信息（仅Type=4时回填）
     */
    public $MaskPolicy;

    /**
     * @var boolean 是否已软删进回收站（v3.5 新增）；ListTags 恒返回 false（回收站不通过 OpenAPI 暴露）
     */
    public $IsDeleted;

    /**
     * @var string 删除人 UIN（仅 IsDeleted=true 时有值）
     */
    public $DeletedBy;

    /**
     * @var string 删除时间（13 位毫秒时间戳，仅 IsDeleted=true 时有值；0 表示未知）
     */
    public $DeletedTime;

    /**
     * @param string $TagId 标签主键ID
     * @param string $TagName 标签名称
     * @param string $Description 标签描述
     * @param string $WorkspaceId 工作空间：all-跨工作空间，其他值-工作空间隔离
     * @param integer $Control 管控状态；枚举值：1-UNCONTROLLED:未管控，2-SYSTEM_CONTROLLED:系统定义已管控，3-CUSTOMER_CONTROLLED:用户自定义已管控
     * @param string $CreateUserUin 创建人腾讯云子账号UIN
     * @param string $UpdateUserUin 最后修改人腾讯云子账号UIN
     * @param string $CreateTime 创建时间（毫秒时间戳）
     * @param string $ModifyTime 更新时间（毫秒时间戳）
     * @param array $TagValues 标签值列表；TagType=4（脱敏标签）时可为空
     * @param integer $Type 标签类型；枚举值：1-GOVERNANCE_LABEL:治理标签，2-CUSTOM_LABEL:自定义标签，3-PROPERTY_LABEL:属性标签，4-DESENSITIZATION_LABEL:脱敏标签
     * @param integer $SourceType 标签来源类型：1-系统，2-自定义
     * @param array $SecurityTypes 安全规范类型（仅Type=4有效）；枚举值：PII/GDPR/HIPAA/PCI-DSS/CCPA/PDPA
     * @param TagMaskPolicyBrief $MaskPolicy 关联的脱敏策略简要信息（仅Type=4时回填）
     * @param boolean $IsDeleted 是否已软删进回收站（v3.5 新增）；ListTags 恒返回 false（回收站不通过 OpenAPI 暴露）
     * @param string $DeletedBy 删除人 UIN（仅 IsDeleted=true 时有值）
     * @param string $DeletedTime 删除时间（13 位毫秒时间戳，仅 IsDeleted=true 时有值；0 表示未知）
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("CreateUserUin",$param) and $param["CreateUserUin"] !== null) {
            $this->CreateUserUin = $param["CreateUserUin"];
        }

        if (array_key_exists("UpdateUserUin",$param) and $param["UpdateUserUin"] !== null) {
            $this->UpdateUserUin = $param["UpdateUserUin"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new TagValueItem();
                $obj->deserialize($value);
                array_push($this->TagValues, $obj);
            }
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }

        if (array_key_exists("MaskPolicy",$param) and $param["MaskPolicy"] !== null) {
            $this->MaskPolicy = new TagMaskPolicyBrief();
            $this->MaskPolicy->deserialize($param["MaskPolicy"]);
        }

        if (array_key_exists("IsDeleted",$param) and $param["IsDeleted"] !== null) {
            $this->IsDeleted = $param["IsDeleted"];
        }

        if (array_key_exists("DeletedBy",$param) and $param["DeletedBy"] !== null) {
            $this->DeletedBy = $param["DeletedBy"];
        }

        if (array_key_exists("DeletedTime",$param) and $param["DeletedTime"] !== null) {
            $this->DeletedTime = $param["DeletedTime"];
        }
    }
}

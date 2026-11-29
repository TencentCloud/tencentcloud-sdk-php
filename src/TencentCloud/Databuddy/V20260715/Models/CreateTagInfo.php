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
 * 创建标签入参（CreateTags 接口 Tags 列表的元素）
 *
 * @method string getName() 获取<p>标签名称（必填，最大长度255）</p>
 * @method void setName(string $Name) 设置<p>标签名称（必填，最大长度255）</p>
 * @method string getDescription() 获取<p>标签描述（可选，最大长度1000）</p>
 * @method void setDescription(string $Description) 设置<p>标签描述（可选，最大长度1000）</p>
 * @method integer getControl() 获取<p>管控状态（可选，默认为 1 未管控）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
 * @method void setControl(integer $Control) 设置<p>管控状态（可选，默认为 1 未管控）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
 * @method array getTagValues() 获取<p>标签值列表（可选）；Type=4（脱敏标签）时非必填</p>
 * @method void setTagValues(array $TagValues) 设置<p>标签值列表（可选）；Type=4（脱敏标签）时非必填</p>
 * @method integer getType() 获取<p>标签类型</p><p>枚举值：</p><ul><li>1：治理标签</li><li>2：自定义标签</li><li>3：属性标签</li><li>4：脱敏标签</li></ul>
 * @method void setType(integer $Type) 设置<p>标签类型</p><p>枚举值：</p><ul><li>1：治理标签</li><li>2：自定义标签</li><li>3：属性标签</li><li>4：脱敏标签</li></ul>
 * @method integer getSourceType() 获取<p>标签来源类型</p><p>枚举值：</p><ul><li>1：系统标签</li><li>2：自定义标签</li></ul>
 * @method void setSourceType(integer $SourceType) 设置<p>标签来源类型</p><p>枚举值：</p><ul><li>1：系统标签</li><li>2：自定义标签</li></ul>
 * @method array getSecurityTypes() 获取<p>安全规范类型列表，仅对脱敏标签（Type=4）有效</p><p>枚举值：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA</p>
 * @method void setSecurityTypes(array $SecurityTypes) 设置<p>安全规范类型列表，仅对脱敏标签（Type=4）有效</p><p>枚举值：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA</p>
 * @method string getPolicyId() 获取<p>关联的脱敏策略ID（仅当 Type=4 脱敏标签时有效，可空）。空字符串=不关联策略，仅创建标签</p>
 * @method void setPolicyId(string $PolicyId) 设置<p>关联的脱敏策略ID（仅当 Type=4 脱敏标签时有效，可空）。空字符串=不关联策略，仅创建标签</p>
 * @method string getPolicyBindingWorkspaceId() 获取<p>关联调用方的工作空间ID（仅当 PolicyId 非空时有效）</p>
 * @method void setPolicyBindingWorkspaceId(string $PolicyBindingWorkspaceId) 设置<p>关联调用方的工作空间ID（仅当 PolicyId 非空时有效）</p>
 */
class CreateTagInfo extends AbstractModel
{
    /**
     * @var string <p>标签名称（必填，最大长度255）</p>
     */
    public $Name;

    /**
     * @var string <p>标签描述（可选，最大长度1000）</p>
     */
    public $Description;

    /**
     * @var integer <p>管控状态（可选，默认为 1 未管控）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
     */
    public $Control;

    /**
     * @var array <p>标签值列表（可选）；Type=4（脱敏标签）时非必填</p>
     */
    public $TagValues;

    /**
     * @var integer <p>标签类型</p><p>枚举值：</p><ul><li>1：治理标签</li><li>2：自定义标签</li><li>3：属性标签</li><li>4：脱敏标签</li></ul>
     */
    public $Type;

    /**
     * @var integer <p>标签来源类型</p><p>枚举值：</p><ul><li>1：系统标签</li><li>2：自定义标签</li></ul>
     */
    public $SourceType;

    /**
     * @var array <p>安全规范类型列表，仅对脱敏标签（Type=4）有效</p><p>枚举值：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA</p>
     */
    public $SecurityTypes;

    /**
     * @var string <p>关联的脱敏策略ID（仅当 Type=4 脱敏标签时有效，可空）。空字符串=不关联策略，仅创建标签</p>
     */
    public $PolicyId;

    /**
     * @var string <p>关联调用方的工作空间ID（仅当 PolicyId 非空时有效）</p>
     */
    public $PolicyBindingWorkspaceId;

    /**
     * @param string $Name <p>标签名称（必填，最大长度255）</p>
     * @param string $Description <p>标签描述（可选，最大长度1000）</p>
     * @param integer $Control <p>管控状态（可选，默认为 1 未管控）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
     * @param array $TagValues <p>标签值列表（可选）；Type=4（脱敏标签）时非必填</p>
     * @param integer $Type <p>标签类型</p><p>枚举值：</p><ul><li>1：治理标签</li><li>2：自定义标签</li><li>3：属性标签</li><li>4：脱敏标签</li></ul>
     * @param integer $SourceType <p>标签来源类型</p><p>枚举值：</p><ul><li>1：系统标签</li><li>2：自定义标签</li></ul>
     * @param array $SecurityTypes <p>安全规范类型列表，仅对脱敏标签（Type=4）有效</p><p>枚举值：PII / GDPR / HIPAA / PCI-DSS / CCPA / PDPA</p>
     * @param string $PolicyId <p>关联的脱敏策略ID（仅当 Type=4 脱敏标签时有效，可空）。空字符串=不关联策略，仅创建标签</p>
     * @param string $PolicyBindingWorkspaceId <p>关联调用方的工作空间ID（仅当 PolicyId 非空时有效）</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("TagValues",$param) and $param["TagValues"] !== null) {
            $this->TagValues = [];
            foreach ($param["TagValues"] as $key => $value){
                $obj = new CreateTagValueInfo();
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

        if (array_key_exists("PolicyId",$param) and $param["PolicyId"] !== null) {
            $this->PolicyId = $param["PolicyId"];
        }

        if (array_key_exists("PolicyBindingWorkspaceId",$param) and $param["PolicyBindingWorkspaceId"] !== null) {
            $this->PolicyBindingWorkspaceId = $param["PolicyBindingWorkspaceId"];
        }
    }
}

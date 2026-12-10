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
 * ListTags请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间ID（必填）</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间ID（必填）</p>
 * @method array getTagIds() 获取<p>标签ID列表（可选，精确过滤，多个ID用数组传入）<br>来源：ListTags 返回的 Items[].TagId 或 CreateTags 返回的 TagIds[]</p>
 * @method void setTagIds(array $TagIds) 设置<p>标签ID列表（可选，精确过滤，多个ID用数组传入）<br>来源：ListTags 返回的 Items[].TagId 或 CreateTags 返回的 TagIds[]</p>
 * @method array getTagNames() 获取<p>标签名称列表（可选，精确查询，多个名称用数组传入；KeyWord 优先级更高）</p>
 * @method void setTagNames(array $TagNames) 设置<p>标签名称列表（可选，精确查询，多个名称用数组传入；KeyWord 优先级更高）</p>
 * @method integer getControl() 获取<p>管控状态过滤（可选，不传则不过滤）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
 * @method void setControl(integer $Control) 设置<p>管控状态过滤（可选，不传则不过滤）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
 * @method array getTypes() 获取<p>标签类型列表（可选，多选，不传默认查询类型1和2）</p><p>枚举值：</p><ul><li>1：GOVERNANCE_LABEL：治理标签</li><li>2：CUSTOM_LABEL：自定义标签</li><li>3：PROPERTY_LABEL：属性标签</li><li>4：DESENSITIZATION_LABEL：脱敏标签</li></ul>
 * @method void setTypes(array $Types) 设置<p>标签类型列表（可选，多选，不传默认查询类型1和2）</p><p>枚举值：</p><ul><li>1：GOVERNANCE_LABEL：治理标签</li><li>2：CUSTOM_LABEL：自定义标签</li><li>3：PROPERTY_LABEL：属性标签</li><li>4：DESENSITIZATION_LABEL：脱敏标签</li></ul>
 * @method string getKeyWord() 获取<p>已废弃，请使用Keyword。关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
 * @method void setKeyWord(string $KeyWord) 设置<p>已废弃，请使用Keyword。关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
 * @method array getOrderBy() 获取<p>排序方式列表（可选），不传默认按 ID 降序；每项格式为 "字段名 方向"</p><p>支持字段：</p><ul><li>CreateTime：创建时间</li><li>Id：标签ID</li></ul><p>支持方向：asc（升序）、desc（降序），不区分大小写</p><p>⚠️ 字段名或方向非法时返回参数错误</p>
 * @method void setOrderBy(array $OrderBy) 设置<p>排序方式列表（可选），不传默认按 ID 降序；每项格式为 "字段名 方向"</p><p>支持字段：</p><ul><li>CreateTime：创建时间</li><li>Id：标签ID</li></ul><p>支持方向：asc（升序）、desc（降序），不区分大小写</p><p>⚠️ 字段名或方向非法时返回参数错误</p>
 * @method array getSourceTypes() 获取<p>来源类型筛选（可选，不传不过滤）</p><p>枚举值：</p><ul><li>1：系统标签（由系统初始化注入）</li><li>2：自定义标签（用户创建）</li></ul>
 * @method void setSourceTypes(array $SourceTypes) 设置<p>来源类型筛选（可选，不传不过滤）</p><p>枚举值：</p><ul><li>1：系统标签（由系统初始化注入）</li><li>2：自定义标签（用户创建）</li></ul>
 * @method array getSecurityTypes() 获取<p>安全规范筛选（可选，仅对 Type=4 脱敏标签有效，不传不过滤，大小写敏感）</p><p>枚举值：</p><ul><li>PII：个人身份信息</li><li>GDPR：欧盟通用数据保护条例</li><li>HIPAA：美国健康保险可携性和责任法案</li><li>PCI-DSS：支付卡行业数据安全标准</li><li>CCPA：加州消费者隐私法案</li><li>PDPA：个人数据保护法</li></ul>
 * @method void setSecurityTypes(array $SecurityTypes) 设置<p>安全规范筛选（可选，仅对 Type=4 脱敏标签有效，不传不过滤，大小写敏感）</p><p>枚举值：</p><ul><li>PII：个人身份信息</li><li>GDPR：欧盟通用数据保护条例</li><li>HIPAA：美国健康保险可携性和责任法案</li><li>PCI-DSS：支付卡行业数据安全标准</li><li>CCPA：加州消费者隐私法案</li><li>PDPA：个人数据保护法</li></ul>
 * @method integer getPolicyBindStatus() 获取<p>策略关联状态筛选（可选，仅对 Type=4 脱敏标签有效）</p><p>枚举值：</p><ul><li>0：不过滤（默认）</li><li>1：已关联脱敏策略</li><li>2：未关联脱敏策略</li></ul>
 * @method void setPolicyBindStatus(integer $PolicyBindStatus) 设置<p>策略关联状态筛选（可选，仅对 Type=4 脱敏标签有效）</p><p>枚举值：</p><ul><li>0：不过滤（默认）</li><li>1：已关联脱敏策略</li><li>2：未关联脱敏策略</li></ul>
 * @method boolean getShared() 获取<p>是否查询租户共享标签（可选）：true-跨工作空间共享标签，false-当前工作空间标签</p>
 * @method void setShared(boolean $Shared) 设置<p>是否查询租户共享标签（可选）：true-跨工作空间共享标签，false-当前工作空间标签</p>
 * @method integer getPageNumber() 获取<p>页码（可选），从1开始，默认为1</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>页码（可选），从1开始，默认为1</p>
 * @method integer getPageSize() 获取<p>每页返回数量（可选），默认10，最小10，最大200</p>
 * @method void setPageSize(integer $PageSize) 设置<p>每页返回数量（可选），默认10，最小10，最大200</p>
 * @method string getKeyword() 获取<p>关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
 * @method void setKeyword(string $Keyword) 设置<p>关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
 */
class ListTagsRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间ID（必填）</p>
     */
    public $WorkspaceId;

    /**
     * @var array <p>标签ID列表（可选，精确过滤，多个ID用数组传入）<br>来源：ListTags 返回的 Items[].TagId 或 CreateTags 返回的 TagIds[]</p>
     */
    public $TagIds;

    /**
     * @var array <p>标签名称列表（可选，精确查询，多个名称用数组传入；KeyWord 优先级更高）</p>
     */
    public $TagNames;

    /**
     * @var integer <p>管控状态过滤（可选，不传则不过滤）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
     */
    public $Control;

    /**
     * @var array <p>标签类型列表（可选，多选，不传默认查询类型1和2）</p><p>枚举值：</p><ul><li>1：GOVERNANCE_LABEL：治理标签</li><li>2：CUSTOM_LABEL：自定义标签</li><li>3：PROPERTY_LABEL：属性标签</li><li>4：DESENSITIZATION_LABEL：脱敏标签</li></ul>
     */
    public $Types;

    /**
     * @var string <p>已废弃，请使用Keyword。关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
     */
    public $KeyWord;

    /**
     * @var array <p>排序方式列表（可选），不传默认按 ID 降序；每项格式为 "字段名 方向"</p><p>支持字段：</p><ul><li>CreateTime：创建时间</li><li>Id：标签ID</li></ul><p>支持方向：asc（升序）、desc（降序），不区分大小写</p><p>⚠️ 字段名或方向非法时返回参数错误</p>
     */
    public $OrderBy;

    /**
     * @var array <p>来源类型筛选（可选，不传不过滤）</p><p>枚举值：</p><ul><li>1：系统标签（由系统初始化注入）</li><li>2：自定义标签（用户创建）</li></ul>
     */
    public $SourceTypes;

    /**
     * @var array <p>安全规范筛选（可选，仅对 Type=4 脱敏标签有效，不传不过滤，大小写敏感）</p><p>枚举值：</p><ul><li>PII：个人身份信息</li><li>GDPR：欧盟通用数据保护条例</li><li>HIPAA：美国健康保险可携性和责任法案</li><li>PCI-DSS：支付卡行业数据安全标准</li><li>CCPA：加州消费者隐私法案</li><li>PDPA：个人数据保护法</li></ul>
     */
    public $SecurityTypes;

    /**
     * @var integer <p>策略关联状态筛选（可选，仅对 Type=4 脱敏标签有效）</p><p>枚举值：</p><ul><li>0：不过滤（默认）</li><li>1：已关联脱敏策略</li><li>2：未关联脱敏策略</li></ul>
     */
    public $PolicyBindStatus;

    /**
     * @var boolean <p>是否查询租户共享标签（可选）：true-跨工作空间共享标签，false-当前工作空间标签</p>
     */
    public $Shared;

    /**
     * @var integer <p>页码（可选），从1开始，默认为1</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>每页返回数量（可选），默认10，最小10，最大200</p>
     */
    public $PageSize;

    /**
     * @var string <p>关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
     */
    public $Keyword;

    /**
     * @param string $WorkspaceId <p>工作空间ID（必填）</p>
     * @param array $TagIds <p>标签ID列表（可选，精确过滤，多个ID用数组传入）<br>来源：ListTags 返回的 Items[].TagId 或 CreateTags 返回的 TagIds[]</p>
     * @param array $TagNames <p>标签名称列表（可选，精确查询，多个名称用数组传入；KeyWord 优先级更高）</p>
     * @param integer $Control <p>管控状态过滤（可选，不传则不过滤）</p><p>枚举值：</p><ul><li>1：UNCONTROLLED：未管控</li><li>2：SYSTEM_CONTROLLED：系统定义已管控</li><li>3：CUSTOMER_CONTROLLED：用户自定义已管控</li></ul>
     * @param array $Types <p>标签类型列表（可选，多选，不传默认查询类型1和2）</p><p>枚举值：</p><ul><li>1：GOVERNANCE_LABEL：治理标签</li><li>2：CUSTOM_LABEL：自定义标签</li><li>3：PROPERTY_LABEL：属性标签</li><li>4：DESENSITIZATION_LABEL：脱敏标签</li></ul>
     * @param string $KeyWord <p>已废弃，请使用Keyword。关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
     * @param array $OrderBy <p>排序方式列表（可选），不传默认按 ID 降序；每项格式为 "字段名 方向"</p><p>支持字段：</p><ul><li>CreateTime：创建时间</li><li>Id：标签ID</li></ul><p>支持方向：asc（升序）、desc（降序），不区分大小写</p><p>⚠️ 字段名或方向非法时返回参数错误</p>
     * @param array $SourceTypes <p>来源类型筛选（可选，不传不过滤）</p><p>枚举值：</p><ul><li>1：系统标签（由系统初始化注入）</li><li>2：自定义标签（用户创建）</li></ul>
     * @param array $SecurityTypes <p>安全规范筛选（可选，仅对 Type=4 脱敏标签有效，不传不过滤，大小写敏感）</p><p>枚举值：</p><ul><li>PII：个人身份信息</li><li>GDPR：欧盟通用数据保护条例</li><li>HIPAA：美国健康保险可携性和责任法案</li><li>PCI-DSS：支付卡行业数据安全标准</li><li>CCPA：加州消费者隐私法案</li><li>PDPA：个人数据保护法</li></ul>
     * @param integer $PolicyBindStatus <p>策略关联状态筛选（可选，仅对 Type=4 脱敏标签有效）</p><p>枚举值：</p><ul><li>0：不过滤（默认）</li><li>1：已关联脱敏策略</li><li>2：未关联脱敏策略</li></ul>
     * @param boolean $Shared <p>是否查询租户共享标签（可选）：true-跨工作空间共享标签，false-当前工作空间标签</p>
     * @param integer $PageNumber <p>页码（可选），从1开始，默认为1</p>
     * @param integer $PageSize <p>每页返回数量（可选），默认10，最小10，最大200</p>
     * @param string $Keyword <p>关键词（可选，模糊查询标签名称，优先级高于TagNames）</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("TagNames",$param) and $param["TagNames"] !== null) {
            $this->TagNames = $param["TagNames"];
        }

        if (array_key_exists("Control",$param) and $param["Control"] !== null) {
            $this->Control = $param["Control"];
        }

        if (array_key_exists("Types",$param) and $param["Types"] !== null) {
            $this->Types = $param["Types"];
        }

        if (array_key_exists("KeyWord",$param) and $param["KeyWord"] !== null) {
            $this->KeyWord = $param["KeyWord"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }

        if (array_key_exists("SourceTypes",$param) and $param["SourceTypes"] !== null) {
            $this->SourceTypes = $param["SourceTypes"];
        }

        if (array_key_exists("SecurityTypes",$param) and $param["SecurityTypes"] !== null) {
            $this->SecurityTypes = $param["SecurityTypes"];
        }

        if (array_key_exists("PolicyBindStatus",$param) and $param["PolicyBindStatus"] !== null) {
            $this->PolicyBindStatus = $param["PolicyBindStatus"];
        }

        if (array_key_exists("Shared",$param) and $param["Shared"] !== null) {
            $this->Shared = $param["Shared"];
        }

        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Keyword",$param) and $param["Keyword"] !== null) {
            $this->Keyword = $param["Keyword"];
        }
    }
}

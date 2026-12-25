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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 有序参数改写配置
 *
 * @method string getSchema() 获取规则格式。取值：v2。
 * @method void setSchema(string $Schema) 设置规则格式。取值：v2。
 * @method boolean getEnabled() 获取是否启用参数改写。true 表示启用，false 表示停用。停用后已保存的规则不生效。
 * @method void setEnabled(boolean $Enabled) 设置是否启用参数改写。true 表示启用，false 表示停用。停用后已保存的规则不生效。
 * @method boolean getLegacy() 获取是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。
 * @method void setLegacy(boolean $Legacy) 设置是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。
 * @method array getRequestRules() 获取请求阶段规则列表。最多 32 条。规则位置只允许 req-body 或 req-query。
 * @method void setRequestRules(array $RequestRules) 设置请求阶段规则列表。最多 32 条。规则位置只允许 req-body 或 req-query。
 * @method array getResponseRules() 获取响应阶段规则列表。最多 32 条。规则位置只允许 resp-body。非空数组按元素改写，空数组保持为空数组，空对象可以写入子字段。
 * @method void setResponseRules(array $ResponseRules) 设置响应阶段规则列表。最多 32 条。规则位置只允许 resp-body。非空数组按元素改写，空数组保持为空数组，空对象可以写入子字段。
 */
class AIGWLLMParamRewriteConfigV2 extends AbstractModel
{
    /**
     * @var string 规则格式。取值：v2。
     */
    public $Schema;

    /**
     * @var boolean 是否启用参数改写。true 表示启用，false 表示停用。停用后已保存的规则不生效。
     */
    public $Enabled;

    /**
     * @var boolean 是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。
     */
    public $Legacy;

    /**
     * @var array 请求阶段规则列表。最多 32 条。规则位置只允许 req-body 或 req-query。
     */
    public $RequestRules;

    /**
     * @var array 响应阶段规则列表。最多 32 条。规则位置只允许 resp-body。非空数组按元素改写，空数组保持为空数组，空对象可以写入子字段。
     */
    public $ResponseRules;

    /**
     * @param string $Schema 规则格式。取值：v2。
     * @param boolean $Enabled 是否启用参数改写。true 表示启用，false 表示停用。停用后已保存的规则不生效。
     * @param boolean $Legacy 是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。
     * @param array $RequestRules 请求阶段规则列表。最多 32 条。规则位置只允许 req-body 或 req-query。
     * @param array $ResponseRules 响应阶段规则列表。最多 32 条。规则位置只允许 resp-body。非空数组按元素改写，空数组保持为空数组，空对象可以写入子字段。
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
        if (array_key_exists("Schema",$param) and $param["Schema"] !== null) {
            $this->Schema = $param["Schema"];
        }

        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Legacy",$param) and $param["Legacy"] !== null) {
            $this->Legacy = $param["Legacy"];
        }

        if (array_key_exists("RequestRules",$param) and $param["RequestRules"] !== null) {
            $this->RequestRules = [];
            foreach ($param["RequestRules"] as $key => $value){
                $obj = new AIGWLLMParamRewriteRuleV2();
                $obj->deserialize($value);
                array_push($this->RequestRules, $obj);
            }
        }

        if (array_key_exists("ResponseRules",$param) and $param["ResponseRules"] !== null) {
            $this->ResponseRules = [];
            foreach ($param["ResponseRules"] as $key => $value){
                $obj = new AIGWLLMParamRewriteRuleV2();
                $obj->deserialize($value);
                array_push($this->ResponseRules, $obj);
            }
        }
    }
}

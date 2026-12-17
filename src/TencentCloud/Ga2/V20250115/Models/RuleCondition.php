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
namespace TencentCloud\Ga2\V20250115\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 七层转发规则条件信息
 *
 * @method string getRuleConditionType() 获取<p>七层转发规则条件类型</p><p>枚举值：</p><ul><li>Path： Path</li></ul>
 * @method void setRuleConditionType(string $RuleConditionType) 设置<p>七层转发规则条件类型</p><p>枚举值：</p><ul><li>Path： Path</li></ul>
 * @method array getRuleConditionValue() 获取<p>七层转发规则条件值</p><p>参数格式：当 PathMatchType 为 LEGACY 时，只允许大小写字母、数字及 $ - _ . + / &amp; ~ @ : 单引号；当 PathMatchType 为 REGEX 或 REGEX_IGNORE_CASE 时，为 PCRE 兼容的正则表达式（不带 ~ 前缀），只允许大小写字母、数字及 . - _ / = ? ~ ^ * $ : ( ) [ ] + | ! &amp; 单引号 @ 反斜杠；</p><p>入参限制：数组长度不能超过1</p>
 * @method void setRuleConditionValue(array $RuleConditionValue) 设置<p>七层转发规则条件值</p><p>参数格式：当 PathMatchType 为 LEGACY 时，只允许大小写字母、数字及 $ - _ . + / &amp; ~ @ : 单引号；当 PathMatchType 为 REGEX 或 REGEX_IGNORE_CASE 时，为 PCRE 兼容的正则表达式（不带 ~ 前缀），只允许大小写字母、数字及 . - _ / = ? ~ ^ * $ : ( ) [ ] + | ! &amp; 单引号 @ 反斜杠；</p><p>入参限制：数组长度不能超过1</p>
 * @method string getPathMatchType() 获取<p>七层转发规则路径匹配类型</p><p>枚举值：</p><ul><li>LEGACY： 精确匹配</li><li>REGEX： 正则匹配（区分大小写）</li><li>REGEX_IGNORE_CASE： 正则匹配（不区分大小写）</li></ul><p>默认值：LEGACY</p>
 * @method void setPathMatchType(string $PathMatchType) 设置<p>七层转发规则路径匹配类型</p><p>枚举值：</p><ul><li>LEGACY： 精确匹配</li><li>REGEX： 正则匹配（区分大小写）</li><li>REGEX_IGNORE_CASE： 正则匹配（不区分大小写）</li></ul><p>默认值：LEGACY</p>
 */
class RuleCondition extends AbstractModel
{
    /**
     * @var string <p>七层转发规则条件类型</p><p>枚举值：</p><ul><li>Path： Path</li></ul>
     */
    public $RuleConditionType;

    /**
     * @var array <p>七层转发规则条件值</p><p>参数格式：当 PathMatchType 为 LEGACY 时，只允许大小写字母、数字及 $ - _ . + / &amp; ~ @ : 单引号；当 PathMatchType 为 REGEX 或 REGEX_IGNORE_CASE 时，为 PCRE 兼容的正则表达式（不带 ~ 前缀），只允许大小写字母、数字及 . - _ / = ? ~ ^ * $ : ( ) [ ] + | ! &amp; 单引号 @ 反斜杠；</p><p>入参限制：数组长度不能超过1</p>
     */
    public $RuleConditionValue;

    /**
     * @var string <p>七层转发规则路径匹配类型</p><p>枚举值：</p><ul><li>LEGACY： 精确匹配</li><li>REGEX： 正则匹配（区分大小写）</li><li>REGEX_IGNORE_CASE： 正则匹配（不区分大小写）</li></ul><p>默认值：LEGACY</p>
     */
    public $PathMatchType;

    /**
     * @param string $RuleConditionType <p>七层转发规则条件类型</p><p>枚举值：</p><ul><li>Path： Path</li></ul>
     * @param array $RuleConditionValue <p>七层转发规则条件值</p><p>参数格式：当 PathMatchType 为 LEGACY 时，只允许大小写字母、数字及 $ - _ . + / &amp; ~ @ : 单引号；当 PathMatchType 为 REGEX 或 REGEX_IGNORE_CASE 时，为 PCRE 兼容的正则表达式（不带 ~ 前缀），只允许大小写字母、数字及 . - _ / = ? ~ ^ * $ : ( ) [ ] + | ! &amp; 单引号 @ 反斜杠；</p><p>入参限制：数组长度不能超过1</p>
     * @param string $PathMatchType <p>七层转发规则路径匹配类型</p><p>枚举值：</p><ul><li>LEGACY： 精确匹配</li><li>REGEX： 正则匹配（区分大小写）</li><li>REGEX_IGNORE_CASE： 正则匹配（不区分大小写）</li></ul><p>默认值：LEGACY</p>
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
        if (array_key_exists("RuleConditionType",$param) and $param["RuleConditionType"] !== null) {
            $this->RuleConditionType = $param["RuleConditionType"];
        }

        if (array_key_exists("RuleConditionValue",$param) and $param["RuleConditionValue"] !== null) {
            $this->RuleConditionValue = $param["RuleConditionValue"];
        }

        if (array_key_exists("PathMatchType",$param) and $param["PathMatchType"] !== null) {
            $this->PathMatchType = $param["PathMatchType"];
        }
    }
}

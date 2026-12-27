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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 高级过滤规则
 *
 * @method string getKey() 获取用于过滤日志的字段名。自建 Kubernetes 采集配置中不能为空，且仅允许字母、数字及 _、.、/、@、-。
 * @method void setKey(string $Key) 设置用于过滤日志的字段名。自建 Kubernetes 采集配置中不能为空，且仅允许字母、数字及 _、.、/、@、-。
 * @method integer getRule() 获取过滤规则：0 表示等于，1 表示字段存在，2 表示字段不存在。自建 Kubernetes 采集配置还支持 3，表示不等于。
 * @method void setRule(integer $Rule) 设置过滤规则：0 表示等于，1 表示字段存在，2 表示字段不存在。自建 Kubernetes 采集配置还支持 3，表示不等于。
 * @method string getValue() 获取过滤匹配值。自建 Kubernetes 采集配置中，Rule 为 0（等于）或 3（不等于）时按此值匹配，允许空字符串；Rule 为 1 或 2 时按字段是否存在过滤，无需传入 Value。
 * @method void setValue(string $Value) 设置过滤匹配值。自建 Kubernetes 采集配置中，Rule 为 0（等于）或 3（不等于）时按此值匹配，允许空字符串；Rule 为 1 或 2 时按字段是否存在过滤，无需传入 Value。
 */
class AdvanceFilterRuleInfo extends AbstractModel
{
    /**
     * @var string 用于过滤日志的字段名。自建 Kubernetes 采集配置中不能为空，且仅允许字母、数字及 _、.、/、@、-。
     */
    public $Key;

    /**
     * @var integer 过滤规则：0 表示等于，1 表示字段存在，2 表示字段不存在。自建 Kubernetes 采集配置还支持 3，表示不等于。
     */
    public $Rule;

    /**
     * @var string 过滤匹配值。自建 Kubernetes 采集配置中，Rule 为 0（等于）或 3（不等于）时按此值匹配，允许空字符串；Rule 为 1 或 2 时按字段是否存在过滤，无需传入 Value。
     */
    public $Value;

    /**
     * @param string $Key 用于过滤日志的字段名。自建 Kubernetes 采集配置中不能为空，且仅允许字母、数字及 _、.、/、@、-。
     * @param integer $Rule 过滤规则：0 表示等于，1 表示字段存在，2 表示字段不存在。自建 Kubernetes 采集配置还支持 3，表示不等于。
     * @param string $Value 过滤匹配值。自建 Kubernetes 采集配置中，Rule 为 0（等于）或 3（不等于）时按此值匹配，允许空字符串；Rule 为 1 或 2 时按字段是否存在过滤，无需传入 Value。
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
        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Rule",$param) and $param["Rule"] !== null) {
            $this->Rule = $param["Rule"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}

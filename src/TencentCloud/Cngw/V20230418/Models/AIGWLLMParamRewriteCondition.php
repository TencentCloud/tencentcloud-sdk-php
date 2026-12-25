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
 * 参数改写匹配条件
 *
 * @method string getLocation() 获取位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
 * @method void setLocation(string $Location) 设置位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
 * @method string getKey() 获取参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。
 * @method void setKey(string $Key) 设置参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。
 * @method string getOperator() 获取比较方式。取值：
- eq：等于
- ne：不等于
- exists：字段存在
- absent：字段不存在
等于和不等于需要 Value。存在和不存在不要传 Value。
 * @method void setOperator(string $Operator) 设置比较方式。取值：
- eq：等于
- ne：不等于
- exists：字段存在
- absent：字段不存在
等于和不等于需要 Value。存在和不存在不要传 Value。
 * @method string getValueType() 获取条件值类型。取值：string、number、boolean、json。等于和不等于未传时按 string 处理。
 * @method void setValueType(string $ValueType) 设置条件值类型。取值：string、number、boolean、json。等于和不等于未传时按 string 处理。
 * @method string getValue() 获取参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。
 * @method void setValue(string $Value) 设置参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。
 */
class AIGWLLMParamRewriteCondition extends AbstractModel
{
    /**
     * @var string 位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
     */
    public $Location;

    /**
     * @var string 参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。
     */
    public $Key;

    /**
     * @var string 比较方式。取值：
- eq：等于
- ne：不等于
- exists：字段存在
- absent：字段不存在
等于和不等于需要 Value。存在和不存在不要传 Value。
     */
    public $Operator;

    /**
     * @var string 条件值类型。取值：string、number、boolean、json。等于和不等于未传时按 string 处理。
     */
    public $ValueType;

    /**
     * @var string 参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。
     */
    public $Value;

    /**
     * @param string $Location 位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
     * @param string $Key 参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。
     * @param string $Operator 比较方式。取值：
- eq：等于
- ne：不等于
- exists：字段存在
- absent：字段不存在
等于和不等于需要 Value。存在和不存在不要传 Value。
     * @param string $ValueType 条件值类型。取值：string、number、boolean、json。等于和不等于未传时按 string 处理。
     * @param string $Value 参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。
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
        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Operator",$param) and $param["Operator"] !== null) {
            $this->Operator = $param["Operator"];
        }

        if (array_key_exists("ValueType",$param) and $param["ValueType"] !== null) {
            $this->ValueType = $param["ValueType"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}

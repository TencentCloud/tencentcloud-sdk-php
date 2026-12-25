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
 * 有序参数改写动作
 *
 * @method string getOperate() 获取<p>动作。取值：</p><ul><li>add：仅当目标不存在时写入</li><li>set：覆盖已有值，不存在则创建</li><li>remove：删除</li><li>rename：重命名<br>与旧接口相同。旧结构的 rename 仅响应 Body 支持，新路径写在 Value。有序规则的 rename 新路径写在 NewKey，不要传 Type 和 Value。</li></ul>
 * @method void setOperate(string $Operate) 设置<p>动作。取值：</p><ul><li>add：仅当目标不存在时写入</li><li>set：覆盖已有值，不存在则创建</li><li>remove：删除</li><li>rename：重命名<br>与旧接口相同。旧结构的 rename 仅响应 Body 支持，新路径写在 Value。有序规则的 rename 新路径写在 NewKey，不要传 Type 和 Value。</li></ul>
 * @method string getKey() 获取<p>参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。</p>
 * @method void setKey(string $Key) 设置<p>参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。</p>
 * @method string getType() 获取<p>参数类型。取值：</p><ul><li>string：字符串</li><li>number：数字</li><li>boolean：布尔</li><li>json：对象或数组</li><li>unset：仅 Legacy 为 true 的兼容动作使用<br>add 和 set 必填。remove 和 rename 不要传。查询参数只允许 string。</li></ul>
 * @method void setType(string $Type) 设置<p>参数类型。取值：</p><ul><li>string：字符串</li><li>number：数字</li><li>boolean：布尔</li><li>json：对象或数组</li><li>unset：仅 Legacy 为 true 的兼容动作使用<br>add 和 set 必填。remove 和 rename 不要传。查询参数只允许 string。</li></ul>
 * @method string getValue() 获取<p>参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。</p>
 * @method void setValue(string $Value) 设置<p>参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。</p>
 * @method string getNewKey() 获取<p>重命名后的参数路径。最大 128 字符。仅动作为 rename 时必填，不能与原路径相同，也不能互为父子路径。其他动作不要传。</p>
 * @method void setNewKey(string $NewKey) 设置<p>重命名后的参数路径。最大 128 字符。仅动作为 rename 时必填，不能与原路径相同，也不能互为父子路径。其他动作不要传。</p>
 * @method boolean getLegacy() 获取<p>是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。</p>
 * @method void setLegacy(boolean $Legacy) 设置<p>是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。</p>
 */
class AIGWLLMParamRewriteAction extends AbstractModel
{
    /**
     * @var string <p>动作。取值：</p><ul><li>add：仅当目标不存在时写入</li><li>set：覆盖已有值，不存在则创建</li><li>remove：删除</li><li>rename：重命名<br>与旧接口相同。旧结构的 rename 仅响应 Body 支持，新路径写在 Value。有序规则的 rename 新路径写在 NewKey，不要传 Type 和 Value。</li></ul>
     */
    public $Operate;

    /**
     * @var string <p>参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。</p>
     */
    public $Key;

    /**
     * @var string <p>参数类型。取值：</p><ul><li>string：字符串</li><li>number：数字</li><li>boolean：布尔</li><li>json：对象或数组</li><li>unset：仅 Legacy 为 true 的兼容动作使用<br>add 和 set 必填。remove 和 rename 不要传。查询参数只允许 string。</li></ul>
     */
    public $Type;

    /**
     * @var string <p>参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。</p>
     */
    public $Value;

    /**
     * @var string <p>重命名后的参数路径。最大 128 字符。仅动作为 rename 时必填，不能与原路径相同，也不能互为父子路径。其他动作不要传。</p>
     */
    public $NewKey;

    /**
     * @var boolean <p>是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。</p>
     */
    public $Legacy;

    /**
     * @param string $Operate <p>动作。取值：</p><ul><li>add：仅当目标不存在时写入</li><li>set：覆盖已有值，不存在则创建</li><li>remove：删除</li><li>rename：重命名<br>与旧接口相同。旧结构的 rename 仅响应 Body 支持，新路径写在 Value。有序规则的 rename 新路径写在 NewKey，不要传 Type 和 Value。</li></ul>
     * @param string $Key <p>参数路径。最大 128 字符。未转义的点号表示分层，反斜杠加点表示键名里的点。不支持数组下标。旧结构中，请求 Body 最多 1 个未转义点号，响应 Body 最多 2 个。有序规则的路径最多 5 段。查询参数不能分层，只允许字母、数字、下划线和中划线。</p>
     * @param string $Type <p>参数类型。取值：</p><ul><li>string：字符串</li><li>number：数字</li><li>boolean：布尔</li><li>json：对象或数组</li><li>unset：仅 Legacy 为 true 的兼容动作使用<br>add 和 set 必填。remove 和 rename 不要传。查询参数只允许 string。</li></ul>
     * @param string $Value <p>参数值。按 JSON 书写，长度不超过 4096 字节。字符串、数字、布尔、对象或数组直接写 JSON 值。等于和不等于时必填；存在、不存在和删除时不要传。旧结构重命名时，该字段是新的参数路径字符串。有序规则重命名使用 NewKey，不要传本字段。</p>
     * @param string $NewKey <p>重命名后的参数路径。最大 128 字符。仅动作为 rename 时必填，不能与原路径相同，也不能互为父子路径。其他动作不要传。</p>
     * @param boolean $Legacy <p>是否来自旧结构。true 表示该配置或动作由旧结构转换而来，类型为 unset，可以按旧结构写回。不改变 add 和 set 的执行方式。false 表示调用方直接提交的有序规则。</p>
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
        if (array_key_exists("Operate",$param) and $param["Operate"] !== null) {
            $this->Operate = $param["Operate"];
        }

        if (array_key_exists("Key",$param) and $param["Key"] !== null) {
            $this->Key = $param["Key"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("NewKey",$param) and $param["NewKey"] !== null) {
            $this->NewKey = $param["NewKey"];
        }

        if (array_key_exists("Legacy",$param) and $param["Legacy"] !== null) {
            $this->Legacy = $param["Legacy"];
        }
    }
}

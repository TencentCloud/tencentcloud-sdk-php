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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * WAA初始化脚本配置
 *
 * @method string getType() 获取<p>脚本内容类型。可选值为 powershell、python。未配置时默认为 powershell。使用 python 时，镜像需预装 Python 3。</p><p>枚举值：</p><ul><li>powershell： 脚本内容为powershell，不填写即为默认powershell</li><li>python： 脚本内容为python</li></ul>
 * @method void setType(string $Type) 设置<p>脚本内容类型。可选值为 powershell、python。未配置时默认为 powershell。使用 python 时，镜像需预装 Python 3。</p><p>枚举值：</p><ul><li>powershell： 脚本内容为powershell，不填写即为默认powershell</li><li>python： 脚本内容为python</li></ul>
 * @method string getContent() 获取<p>UTF-8 编码的脚本正文，最大 32 KiB（32,768 字节），不能包含空字符（NUL）。启动实例时显式传入空字符串 &quot;&quot; 可禁用本次脚本。</p>
 * @method void setContent(string $Content) 设置<p>UTF-8 编码的脚本正文，最大 32 KiB（32,768 字节），不能包含空字符（NUL）。启动实例时显式传入空字符串 &quot;&quot; 可禁用本次脚本。</p>
 * @method integer getTimeoutSeconds() 获取<p>脚本执行的超时时间，单位为秒。取值为 1 至 300 的整数，未配置时默认为 300 秒。</p><p>取值范围：[1, 300]</p><p>单位：秒</p>
 * @method void setTimeoutSeconds(integer $TimeoutSeconds) 设置<p>脚本执行的超时时间，单位为秒。取值为 1 至 300 的整数，未配置时默认为 300 秒。</p><p>取值范围：[1, 300]</p><p>单位：秒</p>
 */
class InitScript extends AbstractModel
{
    /**
     * @var string <p>脚本内容类型。可选值为 powershell、python。未配置时默认为 powershell。使用 python 时，镜像需预装 Python 3。</p><p>枚举值：</p><ul><li>powershell： 脚本内容为powershell，不填写即为默认powershell</li><li>python： 脚本内容为python</li></ul>
     */
    public $Type;

    /**
     * @var string <p>UTF-8 编码的脚本正文，最大 32 KiB（32,768 字节），不能包含空字符（NUL）。启动实例时显式传入空字符串 &quot;&quot; 可禁用本次脚本。</p>
     */
    public $Content;

    /**
     * @var integer <p>脚本执行的超时时间，单位为秒。取值为 1 至 300 的整数，未配置时默认为 300 秒。</p><p>取值范围：[1, 300]</p><p>单位：秒</p>
     */
    public $TimeoutSeconds;

    /**
     * @param string $Type <p>脚本内容类型。可选值为 powershell、python。未配置时默认为 powershell。使用 python 时，镜像需预装 Python 3。</p><p>枚举值：</p><ul><li>powershell： 脚本内容为powershell，不填写即为默认powershell</li><li>python： 脚本内容为python</li></ul>
     * @param string $Content <p>UTF-8 编码的脚本正文，最大 32 KiB（32,768 字节），不能包含空字符（NUL）。启动实例时显式传入空字符串 &quot;&quot; 可禁用本次脚本。</p>
     * @param integer $TimeoutSeconds <p>脚本执行的超时时间，单位为秒。取值为 1 至 300 的整数，未配置时默认为 300 秒。</p><p>取值范围：[1, 300]</p><p>单位：秒</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("TimeoutSeconds",$param) and $param["TimeoutSeconds"] !== null) {
            $this->TimeoutSeconds = $param["TimeoutSeconds"];
        }
    }
}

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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 节点缩容前脚本配置
 *
 * @method string getScriptType() 获取<p>缩容前脚本来源。取值：Custom 使用调用方传入的自定义脚本；Inherit 继承节点组配置的缩容前脚本（默认，空字符串按 Inherit 处理）。</p>
 * @method void setScriptType(string $ScriptType) 设置<p>缩容前脚本来源。取值：Custom 使用调用方传入的自定义脚本；Inherit 继承节点组配置的缩容前脚本（默认，空字符串按 Inherit 处理）。</p>
 * @method string getScript() 获取<p>Base64 编码的缩容前脚本内容。ScriptType 为 Custom 时必填，解码后大小不超过 16KB；Inherit 模式下忽略。</p>
 * @method void setScript(string $Script) 设置<p>Base64 编码的缩容前脚本内容。ScriptType 为 Custom 时必填，解码后大小不超过 16KB；Inherit 模式下忽略。</p>
 */
class PreScaleInScriptConfig extends AbstractModel
{
    /**
     * @var string <p>缩容前脚本来源。取值：Custom 使用调用方传入的自定义脚本；Inherit 继承节点组配置的缩容前脚本（默认，空字符串按 Inherit 处理）。</p>
     */
    public $ScriptType;

    /**
     * @var string <p>Base64 编码的缩容前脚本内容。ScriptType 为 Custom 时必填，解码后大小不超过 16KB；Inherit 模式下忽略。</p>
     */
    public $Script;

    /**
     * @param string $ScriptType <p>缩容前脚本来源。取值：Custom 使用调用方传入的自定义脚本；Inherit 继承节点组配置的缩容前脚本（默认，空字符串按 Inherit 处理）。</p>
     * @param string $Script <p>Base64 编码的缩容前脚本内容。ScriptType 为 Custom 时必填，解码后大小不超过 16KB；Inherit 模式下忽略。</p>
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
        if (array_key_exists("ScriptType",$param) and $param["ScriptType"] !== null) {
            $this->ScriptType = $param["ScriptType"];
        }

        if (array_key_exists("Script",$param) and $param["Script"] !== null) {
            $this->Script = $param["Script"];
        }
    }
}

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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 推理探针 HTTP GET 请求配置。
 *
 * @method string getPath() 获取<p>HTTP 探测路径。</p><p>参数格式：必须以 <code>/</code> 开头，最大长度 256 个字符。</p><p>默认值：<code>/health</code></p>
 * @method void setPath(string $Path) 设置<p>HTTP 探测路径。</p><p>参数格式：必须以 <code>/</code> 开头，最大长度 256 个字符。</p><p>默认值：<code>/health</code></p>
 * @method integer getPort() 获取<p>HTTP 探测端口。</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
 * @method void setPort(integer $Port) 设置<p>HTTP 探测端口。</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
 */
class InferenceProbeHTTPGetConfig extends AbstractModel
{
    /**
     * @var string <p>HTTP 探测路径。</p><p>参数格式：必须以 <code>/</code> 开头，最大长度 256 个字符。</p><p>默认值：<code>/health</code></p>
     */
    public $Path;

    /**
     * @var integer <p>HTTP 探测端口。</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
     */
    public $Port;

    /**
     * @param string $Path <p>HTTP 探测路径。</p><p>参数格式：必须以 <code>/</code> 开头，最大长度 256 个字符。</p><p>默认值：<code>/health</code></p>
     * @param integer $Port <p>HTTP 探测端口。</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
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
        if (array_key_exists("Path",$param) and $param["Path"] !== null) {
            $this->Path = $param["Path"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }
    }
}

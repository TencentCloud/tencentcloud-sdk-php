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
 * 推理探针 TCP 套接字检查配置。
 *
 * @method integer getPort() 获取<p>TCP 套接字探测端口。</p><p>默认值：0</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
 * @method void setPort(integer $Port) 设置<p>TCP 套接字探测端口。</p><p>默认值：0</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
 */
class InferenceProbeTCPSocketConfig extends AbstractModel
{
    /**
     * @var integer <p>TCP 套接字探测端口。</p><p>默认值：0</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
     */
    public $Port;

    /**
     * @param integer $Port <p>TCP 套接字探测端口。</p><p>默认值：0</p><p>若不填充或填充 <code>0</code> 时，则跟随服务 <code>ListenPort</code>；若填充，端口有效取值范围：<code>[1024, 9999]</code>。</p>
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
        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }
    }
}

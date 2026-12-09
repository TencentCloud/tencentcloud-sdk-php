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
 * 模型路由会话亲和配置
 *
 * @method boolean getEnabled() 获取<p>是否开启会话亲和</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否开启会话亲和</p>
 * @method string getSessionKeySource() 获取<p>亲和参数类型</p><p>枚举值：</p><ul><li>header： 请求头</li><li>consumer： 消费者</li></ul>
 * @method void setSessionKeySource(string $SessionKeySource) 设置<p>亲和参数类型</p><p>枚举值：</p><ul><li>header： 请求头</li><li>consumer： 消费者</li></ul>
 * @method integer getTTLSeconds() 获取<p>亲和有效时间</p><p>单位：秒（s）</p>
 * @method void setTTLSeconds(integer $TTLSeconds) 设置<p>亲和有效时间</p><p>单位：秒（s）</p>
 * @method string getHeaderName() 获取<p>请求头参数名</p>
 * @method void setHeaderName(string $HeaderName) 设置<p>请求头参数名</p>
 */
class AIGWRouteSessionAffinityConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启会话亲和</p>
     */
    public $Enabled;

    /**
     * @var string <p>亲和参数类型</p><p>枚举值：</p><ul><li>header： 请求头</li><li>consumer： 消费者</li></ul>
     */
    public $SessionKeySource;

    /**
     * @var integer <p>亲和有效时间</p><p>单位：秒（s）</p>
     */
    public $TTLSeconds;

    /**
     * @var string <p>请求头参数名</p>
     */
    public $HeaderName;

    /**
     * @param boolean $Enabled <p>是否开启会话亲和</p>
     * @param string $SessionKeySource <p>亲和参数类型</p><p>枚举值：</p><ul><li>header： 请求头</li><li>consumer： 消费者</li></ul>
     * @param integer $TTLSeconds <p>亲和有效时间</p><p>单位：秒（s）</p>
     * @param string $HeaderName <p>请求头参数名</p>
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("SessionKeySource",$param) and $param["SessionKeySource"] !== null) {
            $this->SessionKeySource = $param["SessionKeySource"];
        }

        if (array_key_exists("TTLSeconds",$param) and $param["TTLSeconds"] !== null) {
            $this->TTLSeconds = $param["TTLSeconds"];
        }

        if (array_key_exists("HeaderName",$param) and $param["HeaderName"] !== null) {
            $this->HeaderName = $param["HeaderName"];
        }
    }
}

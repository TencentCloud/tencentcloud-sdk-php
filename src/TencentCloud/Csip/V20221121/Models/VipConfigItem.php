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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CKafka 路由 VIP 配置
 *
 * @method string getVip() 获取CKafka 接入地址，格式为域名或 IP 加端口，例如 kafka.example.com:9092
 * @method void setVip(string $Vip) 设置CKafka 接入地址，格式为域名或 IP 加端口，例如 kafka.example.com:9092
 * @method integer getHasPwd() 获取是否需要密码认证
枚举值：
0：不需要密码
1：需要密码
 * @method void setHasPwd(integer $HasPwd) 设置是否需要密码认证
枚举值：
0：不需要密码
1：需要密码
 * @method integer getEnableSSL() 获取是否启用 SSL
枚举值：
0：未启用
1：已启用
 * @method void setEnableSSL(integer $EnableSSL) 设置是否启用 SSL
枚举值：
0：未启用
1：已启用
 */
class VipConfigItem extends AbstractModel
{
    /**
     * @var string CKafka 接入地址，格式为域名或 IP 加端口，例如 kafka.example.com:9092
     */
    public $Vip;

    /**
     * @var integer 是否需要密码认证
枚举值：
0：不需要密码
1：需要密码
     */
    public $HasPwd;

    /**
     * @var integer 是否启用 SSL
枚举值：
0：未启用
1：已启用
     */
    public $EnableSSL;

    /**
     * @param string $Vip CKafka 接入地址，格式为域名或 IP 加端口，例如 kafka.example.com:9092
     * @param integer $HasPwd 是否需要密码认证
枚举值：
0：不需要密码
1：需要密码
     * @param integer $EnableSSL 是否启用 SSL
枚举值：
0：未启用
1：已启用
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
        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("HasPwd",$param) and $param["HasPwd"] !== null) {
            $this->HasPwd = $param["HasPwd"];
        }

        if (array_key_exists("EnableSSL",$param) and $param["EnableSSL"] !== null) {
            $this->EnableSSL = $param["EnableSSL"];
        }
    }
}

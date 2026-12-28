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
namespace TencentCloud\Vpc\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 弹性网卡连接跟踪超时时间配置
 *
 * @method integer getTcpEstablishedTimeout() 获取<p>TCP ESTABLISHED 状态的连接跟踪超时时间，单位：秒。取值范围 [60, 432000]，默认值 1200。</p>
 * @method void setTcpEstablishedTimeout(integer $TcpEstablishedTimeout) 设置<p>TCP ESTABLISHED 状态的连接跟踪超时时间，单位：秒。取值范围 [60, 432000]，默认值 1200。</p>
 * @method integer getTcpTimeWaitTimeout() 获取<p>TCP TIME_WAIT 状态的连接跟踪超时时间，单位：秒。取值范围 [10, 120]，默认值 60。</p>
 * @method void setTcpTimeWaitTimeout(integer $TcpTimeWaitTimeout) 设置<p>TCP TIME_WAIT 状态的连接跟踪超时时间，单位：秒。取值范围 [10, 120]，默认值 60。</p>
 * @method integer getTcpClosedTimeout() 获取<p>TCP CLOSE 状态的连接跟踪超时时间，单位：秒。取值范围 [3, 30]，默认值 10。</p>
 * @method void setTcpClosedTimeout(integer $TcpClosedTimeout) 设置<p>TCP CLOSE 状态的连接跟踪超时时间，单位：秒。取值范围 [3, 30]，默认值 10。</p>
 * @method integer getUdpTimeout() 获取<p>UDP的连接跟踪超时时间，单位：秒。取值范围 [10, 180]，默认值 180。</p>
 * @method void setUdpTimeout(integer $UdpTimeout) 设置<p>UDP的连接跟踪超时时间，单位：秒。取值范围 [10, 180]，默认值 180。</p>
 */
class ConnectionTrackingSpecification extends AbstractModel
{
    /**
     * @var integer <p>TCP ESTABLISHED 状态的连接跟踪超时时间，单位：秒。取值范围 [60, 432000]，默认值 1200。</p>
     */
    public $TcpEstablishedTimeout;

    /**
     * @var integer <p>TCP TIME_WAIT 状态的连接跟踪超时时间，单位：秒。取值范围 [10, 120]，默认值 60。</p>
     */
    public $TcpTimeWaitTimeout;

    /**
     * @var integer <p>TCP CLOSE 状态的连接跟踪超时时间，单位：秒。取值范围 [3, 30]，默认值 10。</p>
     */
    public $TcpClosedTimeout;

    /**
     * @var integer <p>UDP的连接跟踪超时时间，单位：秒。取值范围 [10, 180]，默认值 180。</p>
     */
    public $UdpTimeout;

    /**
     * @param integer $TcpEstablishedTimeout <p>TCP ESTABLISHED 状态的连接跟踪超时时间，单位：秒。取值范围 [60, 432000]，默认值 1200。</p>
     * @param integer $TcpTimeWaitTimeout <p>TCP TIME_WAIT 状态的连接跟踪超时时间，单位：秒。取值范围 [10, 120]，默认值 60。</p>
     * @param integer $TcpClosedTimeout <p>TCP CLOSE 状态的连接跟踪超时时间，单位：秒。取值范围 [3, 30]，默认值 10。</p>
     * @param integer $UdpTimeout <p>UDP的连接跟踪超时时间，单位：秒。取值范围 [10, 180]，默认值 180。</p>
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
        if (array_key_exists("TcpEstablishedTimeout",$param) and $param["TcpEstablishedTimeout"] !== null) {
            $this->TcpEstablishedTimeout = $param["TcpEstablishedTimeout"];
        }

        if (array_key_exists("TcpTimeWaitTimeout",$param) and $param["TcpTimeWaitTimeout"] !== null) {
            $this->TcpTimeWaitTimeout = $param["TcpTimeWaitTimeout"];
        }

        if (array_key_exists("TcpClosedTimeout",$param) and $param["TcpClosedTimeout"] !== null) {
            $this->TcpClosedTimeout = $param["TcpClosedTimeout"];
        }

        if (array_key_exists("UdpTimeout",$param) and $param["UdpTimeout"] !== null) {
            $this->UdpTimeout = $param["UdpTimeout"];
        }
    }
}

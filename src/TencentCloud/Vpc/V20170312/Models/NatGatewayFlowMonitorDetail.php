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
 * nat网关流量监控明细。
 *
 * @method string getPrivateIpAddress() 获取<p>来源<code>IP</code>。</p>
 * @method void setPrivateIpAddress(string $PrivateIpAddress) 设置<p>来源<code>IP</code>。</p>
 * @method integer getInPkg() 获取<p>入包量。</p>
 * @method void setInPkg(integer $InPkg) 设置<p>入包量。</p>
 * @method integer getOutPkg() 获取<p>出包量。</p>
 * @method void setOutPkg(integer $OutPkg) 设置<p>出包量。</p>
 * @method integer getInTraffic() 获取<p>入流量，单位：<code>Byte</code>。</p>
 * @method void setInTraffic(integer $InTraffic) 设置<p>入流量，单位：<code>Byte</code>。</p>
 * @method integer getOutTraffic() 获取<p>出流量，单位：<code>Byte</code>。</p>
 * @method void setOutTraffic(integer $OutTraffic) 设置<p>出流量，单位：<code>Byte</code>。</p>
 * @method integer getConcurrentConnectionCount() 获取<p>并发连接数。仅标准型nat支持此参数。</p>
 * @method void setConcurrentConnectionCount(integer $ConcurrentConnectionCount) 设置<p>并发连接数。仅标准型nat支持此参数。</p>
 * @method integer getNewConnectionRate() 获取<p>新建连接速率。仅标准型nat支持此参数。</p>
 * @method void setNewConnectionRate(integer $NewConnectionRate) 设置<p>新建连接速率。仅标准型nat支持此参数。</p>
 * @method float getInBandwidthLimit() 获取<p>入方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示入方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
 * @method void setInBandwidthLimit(float $InBandwidthLimit) 设置<p>入方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示入方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
 * @method float getOutBandwidthLimit() 获取<p>出方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示出方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
 * @method void setOutBandwidthLimit(float $OutBandwidthLimit) 设置<p>出方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示出方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
 */
class NatGatewayFlowMonitorDetail extends AbstractModel
{
    /**
     * @var string <p>来源<code>IP</code>。</p>
     */
    public $PrivateIpAddress;

    /**
     * @var integer <p>入包量。</p>
     */
    public $InPkg;

    /**
     * @var integer <p>出包量。</p>
     */
    public $OutPkg;

    /**
     * @var integer <p>入流量，单位：<code>Byte</code>。</p>
     */
    public $InTraffic;

    /**
     * @var integer <p>出流量，单位：<code>Byte</code>。</p>
     */
    public $OutTraffic;

    /**
     * @var integer <p>并发连接数。仅标准型nat支持此参数。</p>
     */
    public $ConcurrentConnectionCount;

    /**
     * @var integer <p>新建连接速率。仅标准型nat支持此参数。</p>
     */
    public $NewConnectionRate;

    /**
     * @var float <p>入方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示入方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
     */
    public $InBandwidthLimit;

    /**
     * @var float <p>出方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示出方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
     */
    public $OutBandwidthLimit;

    /**
     * @param string $PrivateIpAddress <p>来源<code>IP</code>。</p>
     * @param integer $InPkg <p>入包量。</p>
     * @param integer $OutPkg <p>出包量。</p>
     * @param integer $InTraffic <p>入流量，单位：<code>Byte</code>。</p>
     * @param integer $OutTraffic <p>出流量，单位：<code>Byte</code>。</p>
     * @param integer $ConcurrentConnectionCount <p>并发连接数。仅标准型nat支持此参数。</p>
     * @param integer $NewConnectionRate <p>新建连接速率。仅标准型nat支持此参数。</p>
     * @param float $InBandwidthLimit <p>入方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示入方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
     * @param float $OutBandwidthLimit <p>出方向带宽限速值。当值为 -1 时，表示未限速；当值大于等于 0 时，表示出方向带宽限速上限。</p><p>单位：Mbps</p><p>默认值：-1</p>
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
        if (array_key_exists("PrivateIpAddress",$param) and $param["PrivateIpAddress"] !== null) {
            $this->PrivateIpAddress = $param["PrivateIpAddress"];
        }

        if (array_key_exists("InPkg",$param) and $param["InPkg"] !== null) {
            $this->InPkg = $param["InPkg"];
        }

        if (array_key_exists("OutPkg",$param) and $param["OutPkg"] !== null) {
            $this->OutPkg = $param["OutPkg"];
        }

        if (array_key_exists("InTraffic",$param) and $param["InTraffic"] !== null) {
            $this->InTraffic = $param["InTraffic"];
        }

        if (array_key_exists("OutTraffic",$param) and $param["OutTraffic"] !== null) {
            $this->OutTraffic = $param["OutTraffic"];
        }

        if (array_key_exists("ConcurrentConnectionCount",$param) and $param["ConcurrentConnectionCount"] !== null) {
            $this->ConcurrentConnectionCount = $param["ConcurrentConnectionCount"];
        }

        if (array_key_exists("NewConnectionRate",$param) and $param["NewConnectionRate"] !== null) {
            $this->NewConnectionRate = $param["NewConnectionRate"];
        }

        if (array_key_exists("InBandwidthLimit",$param) and $param["InBandwidthLimit"] !== null) {
            $this->InBandwidthLimit = $param["InBandwidthLimit"];
        }

        if (array_key_exists("OutBandwidthLimit",$param) and $param["OutBandwidthLimit"] !== null) {
            $this->OutBandwidthLimit = $param["OutBandwidthLimit"];
        }
    }
}

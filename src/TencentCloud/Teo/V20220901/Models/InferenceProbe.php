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
 * 推理探针。
 *
 * @method string getProbeType() 获取<p>探针检查类型。</p><p>枚举值：</p><ul><li>HTTPGet： HTTP GET 方式检查；</li><li>TCPSocket： TCP 套接字方式检查；</li><li>GRPC： GRPC 方式检查。</li></ul><p>默认值：HTTPGet</p>
 * @method void setProbeType(string $ProbeType) 设置<p>探针检查类型。</p><p>枚举值：</p><ul><li>HTTPGet： HTTP GET 方式检查；</li><li>TCPSocket： TCP 套接字方式检查；</li><li>GRPC： GRPC 方式检查。</li></ul><p>默认值：HTTPGet</p>
 * @method InferenceProbeHTTPGetConfig getHTTPGet() 获取<p>HTTP GET 请求检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>HTTPGet</code> 时必填。</p><p> 探测    HTTP 响应状态码大于等于 200 且小于 400 时判定为健康。</p>
 * @method void setHTTPGet(InferenceProbeHTTPGetConfig $HTTPGet) 设置<p>HTTP GET 请求检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>HTTPGet</code> 时必填。</p><p> 探测    HTTP 响应状态码大于等于 200 且小于 400 时判定为健康。</p>
 * @method InferenceProbeTCPSocketConfig getTCPSocket() 获取<p>TCP 套接字检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>TCPSocket</code> 时必填。</p><p>探测成功建立 TCP 连接即视为健康。</p>
 * @method void setTCPSocket(InferenceProbeTCPSocketConfig $TCPSocket) 设置<p>TCP 套接字检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>TCPSocket</code> 时必填。</p><p>探测成功建立 TCP 连接即视为健康。</p>
 * @method InferenceProbeGRPCConfig getGRPC() 获取<p>GRPC 检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>GRPC</code> 时必填。</p><p>调用 gRPC 健康检查接口，响应的 <code>status</code> 为 <code>SERVING</code> 视为健康。</p>
 * @method void setGRPC(InferenceProbeGRPCConfig $GRPC) 设置<p>GRPC 检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>GRPC</code> 时必填。</p><p>调用 gRPC 健康检查接口，响应的 <code>status</code> 为 <code>SERVING</code> 视为健康。</p>
 * @method integer getInitialDelaySeconds() 获取<p>初始延迟时间。</p><p>取值范围：[0, 600]</p><p>单位：秒</p><p>默认值：0</p>
 * @method void setInitialDelaySeconds(integer $InitialDelaySeconds) 设置<p>初始延迟时间。</p><p>取值范围：[0, 600]</p><p>单位：秒</p><p>默认值：0</p>
 * @method integer getPeriodSeconds() 获取<p>探测时间间隔。</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：10</p>
 * @method void setPeriodSeconds(integer $PeriodSeconds) 设置<p>探测时间间隔。</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：10</p>
 * @method integer getTimeoutSeconds() 获取<p>探测超时时间</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：1</p>
 * @method void setTimeoutSeconds(integer $TimeoutSeconds) 设置<p>探测超时时间</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：1</p>
 * @method integer getSuccessThreshold() 获取<p>探测成功阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：1</p><p>启动探针和存活探针取值固定为 1 。</p>
 * @method void setSuccessThreshold(integer $SuccessThreshold) 设置<p>探测成功阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：1</p><p>启动探针和存活探针取值固定为 1 。</p>
 * @method integer getFailureThreshold() 获取<p>探测失败阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：3</p>
 * @method void setFailureThreshold(integer $FailureThreshold) 设置<p>探测失败阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：3</p>
 */
class InferenceProbe extends AbstractModel
{
    /**
     * @var string <p>探针检查类型。</p><p>枚举值：</p><ul><li>HTTPGet： HTTP GET 方式检查；</li><li>TCPSocket： TCP 套接字方式检查；</li><li>GRPC： GRPC 方式检查。</li></ul><p>默认值：HTTPGet</p>
     */
    public $ProbeType;

    /**
     * @var InferenceProbeHTTPGetConfig <p>HTTP GET 请求检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>HTTPGet</code> 时必填。</p><p> 探测    HTTP 响应状态码大于等于 200 且小于 400 时判定为健康。</p>
     */
    public $HTTPGet;

    /**
     * @var InferenceProbeTCPSocketConfig <p>TCP 套接字检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>TCPSocket</code> 时必填。</p><p>探测成功建立 TCP 连接即视为健康。</p>
     */
    public $TCPSocket;

    /**
     * @var InferenceProbeGRPCConfig <p>GRPC 检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>GRPC</code> 时必填。</p><p>调用 gRPC 健康检查接口，响应的 <code>status</code> 为 <code>SERVING</code> 视为健康。</p>
     */
    public $GRPC;

    /**
     * @var integer <p>初始延迟时间。</p><p>取值范围：[0, 600]</p><p>单位：秒</p><p>默认值：0</p>
     */
    public $InitialDelaySeconds;

    /**
     * @var integer <p>探测时间间隔。</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：10</p>
     */
    public $PeriodSeconds;

    /**
     * @var integer <p>探测超时时间</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：1</p>
     */
    public $TimeoutSeconds;

    /**
     * @var integer <p>探测成功阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：1</p><p>启动探针和存活探针取值固定为 1 。</p>
     */
    public $SuccessThreshold;

    /**
     * @var integer <p>探测失败阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：3</p>
     */
    public $FailureThreshold;

    /**
     * @param string $ProbeType <p>探针检查类型。</p><p>枚举值：</p><ul><li>HTTPGet： HTTP GET 方式检查；</li><li>TCPSocket： TCP 套接字方式检查；</li><li>GRPC： GRPC 方式检查。</li></ul><p>默认值：HTTPGet</p>
     * @param InferenceProbeHTTPGetConfig $HTTPGet <p>HTTP GET 请求检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>HTTPGet</code> 时必填。</p><p> 探测    HTTP 响应状态码大于等于 200 且小于 400 时判定为健康。</p>
     * @param InferenceProbeTCPSocketConfig $TCPSocket <p>TCP 套接字检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>TCPSocket</code> 时必填。</p><p>探测成功建立 TCP 连接即视为健康。</p>
     * @param InferenceProbeGRPCConfig $GRPC <p>GRPC 检查配置。</p><p>入参限制：<code>ProbeType</code> 取值为 <code>GRPC</code> 时必填。</p><p>调用 gRPC 健康检查接口，响应的 <code>status</code> 为 <code>SERVING</code> 视为健康。</p>
     * @param integer $InitialDelaySeconds <p>初始延迟时间。</p><p>取值范围：[0, 600]</p><p>单位：秒</p><p>默认值：0</p>
     * @param integer $PeriodSeconds <p>探测时间间隔。</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：10</p>
     * @param integer $TimeoutSeconds <p>探测超时时间</p><p>取值范围：[1, 120]</p><p>单位：秒</p><p>默认值：1</p>
     * @param integer $SuccessThreshold <p>探测成功阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：1</p><p>启动探针和存活探针取值固定为 1 。</p>
     * @param integer $FailureThreshold <p>探测失败阈值。</p><p>取值范围：[1, 120]</p><p>单位：次</p><p>默认值：3</p>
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
        if (array_key_exists("ProbeType",$param) and $param["ProbeType"] !== null) {
            $this->ProbeType = $param["ProbeType"];
        }

        if (array_key_exists("HTTPGet",$param) and $param["HTTPGet"] !== null) {
            $this->HTTPGet = new InferenceProbeHTTPGetConfig();
            $this->HTTPGet->deserialize($param["HTTPGet"]);
        }

        if (array_key_exists("TCPSocket",$param) and $param["TCPSocket"] !== null) {
            $this->TCPSocket = new InferenceProbeTCPSocketConfig();
            $this->TCPSocket->deserialize($param["TCPSocket"]);
        }

        if (array_key_exists("GRPC",$param) and $param["GRPC"] !== null) {
            $this->GRPC = new InferenceProbeGRPCConfig();
            $this->GRPC->deserialize($param["GRPC"]);
        }

        if (array_key_exists("InitialDelaySeconds",$param) and $param["InitialDelaySeconds"] !== null) {
            $this->InitialDelaySeconds = $param["InitialDelaySeconds"];
        }

        if (array_key_exists("PeriodSeconds",$param) and $param["PeriodSeconds"] !== null) {
            $this->PeriodSeconds = $param["PeriodSeconds"];
        }

        if (array_key_exists("TimeoutSeconds",$param) and $param["TimeoutSeconds"] !== null) {
            $this->TimeoutSeconds = $param["TimeoutSeconds"];
        }

        if (array_key_exists("SuccessThreshold",$param) and $param["SuccessThreshold"] !== null) {
            $this->SuccessThreshold = $param["SuccessThreshold"];
        }

        if (array_key_exists("FailureThreshold",$param) and $param["FailureThreshold"] !== null) {
            $this->FailureThreshold = $param["FailureThreshold"];
        }
    }
}

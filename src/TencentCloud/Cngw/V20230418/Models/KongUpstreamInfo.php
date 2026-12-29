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
 * 服务的后端配置
 *
 * @method string getAlgorithm() 获取<p>负载均衡算法，默认为 round-robin，还支持 least-connections、consistent-hashing</p>
 * @method void setAlgorithm(string $Algorithm) 设置<p>负载均衡算法，默认为 round-robin，还支持 least-connections、consistent-hashing</p>
 * @method string getHashOn() 获取<p>一致性哈希依据。取值 ip、header、cookie。仅 Algorithm 为 consistent-hashing 时有效</p>
 * @method void setHashOn(string $HashOn) 设置<p>一致性哈希依据。取值 ip、header、cookie。仅 Algorithm 为 consistent-hashing 时有效</p>
 * @method string getHashOnHeader() 获取<p>HashOn 为 header 时的请求 Header 名称，字符为数字、大小写字母、下划线和连字符</p>
 * @method void setHashOnHeader(string $HashOnHeader) 设置<p>HashOn 为 header 时的请求 Header 名称，字符为数字、大小写字母、下划线和连字符</p>
 * @method string getHashOnCookie() 获取<p>HashOn 为 cookie 时的 Cookie 名称，字符为数字、大小写字母、下划线和连字符</p>
 * @method void setHashOnCookie(string $HashOnCookie) 设置<p>HashOn 为 cookie 时的 Cookie 名称，字符为数字、大小写字母、下划线和连字符</p>
 * @method string getHashOnCookiePath() 获取<p>HashOn 为 cookie 时的 Cookie 路径。不传时为 /，必须以 / 开头</p>
 * @method void setHashOnCookiePath(string $HashOnCookiePath) 设置<p>HashOn 为 cookie 时的 Cookie 路径。不传时为 /，必须以 / 开头</p>
 * @method integer getSlots() 获取<p>一致性哈希的槽位数，范围 10 到 2147483647。仅 Algorithm 为 consistent-hashing 时有效</p>
 * @method void setSlots(integer $Slots) 设置<p>一致性哈希的槽位数，范围 10 到 2147483647。仅 Algorithm 为 consistent-hashing 时有效</p>
 * @method integer getAutoScalingCvmPort() 获取<p>CVM弹性伸缩组端口</p>
 * @method void setAutoScalingCvmPort(integer $AutoScalingCvmPort) 设置<p>CVM弹性伸缩组端口</p>
 * @method string getAutoScalingGroupID() 获取<p>CVM 弹性伸缩组 ID，仅 UpstreamType 为 IPList 时有效。可通过弹性伸缩控制台或 DescribeAutoScalingGroups 获取，且伸缩组 VPC 须与网关 VPC 一致。</p>
 * @method void setAutoScalingGroupID(string $AutoScalingGroupID) 设置<p>CVM 弹性伸缩组 ID，仅 UpstreamType 为 IPList 时有效。可通过弹性伸缩控制台或 DescribeAutoScalingGroups 获取，且伸缩组 VPC 须与网关 VPC 一致。</p>
 * @method string getAutoScalingHookStatus() 获取<p>CVM弹性伸缩组生命周期挂钩状态</p>
 * @method void setAutoScalingHookStatus(string $AutoScalingHookStatus) 设置<p>CVM弹性伸缩组生命周期挂钩状态</p>
 * @method string getAutoScalingTatCmdStatus() 获取<p>CVM弹性伸缩组使用的CVM TAT命令状态</p>
 * @method void setAutoScalingTatCmdStatus(string $AutoScalingTatCmdStatus) 设置<p>CVM弹性伸缩组使用的CVM TAT命令状态</p>
 * @method string getHealthStatus() 获取<p>upstream健康状态HEALTHY（健康）, UNHEALTHY（异常）, HEALTHCHECKS_OFF（未开启）和NONE（不支持健康检查）</p>
 * @method void setHealthStatus(string $HealthStatus) 设置<p>upstream健康状态HEALTHY（健康）, UNHEALTHY（异常）, HEALTHCHECKS_OFF（未开启）和NONE（不支持健康检查）</p>
 * @method string getHost() 获取<p>IP或域名</p>
 * @method void setHost(string $Host) 设置<p>IP或域名</p>
 * @method string getNamespace() 获取<p>命名空间</p>
 * @method void setNamespace(string $Namespace) 设置<p>命名空间</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method string getRealSourceType() 获取<p>精确的服务来源类型，新建服务来源时候传入的类型</p>
 * @method void setRealSourceType(string $RealSourceType) 设置<p>精确的服务来源类型，新建服务来源时候传入的类型</p>
 * @method boolean getScfCamAuthEnable() 获取<p>云函数是否开启CAM鉴权，不填时默认为开启(true)</p>
 * @method void setScfCamAuthEnable(boolean $ScfCamAuthEnable) 设置<p>云函数是否开启CAM鉴权，不填时默认为开启(true)</p>
 * @method boolean getScfIsBase64Encoded() 获取<p>云函数是否开启Base64编码，默认为false</p>
 * @method void setScfIsBase64Encoded(boolean $ScfIsBase64Encoded) 设置<p>云函数是否开启Base64编码，默认为false</p>
 * @method boolean getScfIsIntegratedResponse() 获取<p>云函数是否开启响应集成，默认为false</p>
 * @method void setScfIsIntegratedResponse(boolean $ScfIsIntegratedResponse) 设置<p>云函数是否开启响应集成，默认为false</p>
 * @method string getScfLambdaName() 获取<p>SCF函数名</p>
 * @method void setScfLambdaName(string $ScfLambdaName) 设置<p>SCF函数名</p>
 * @method string getScfLambdaQualifier() 获取<p>SCF函数版本</p>
 * @method void setScfLambdaQualifier(string $ScfLambdaQualifier) 设置<p>SCF函数版本</p>
 * @method string getScfNamespace() 获取<p>SCF函数命名空间</p>
 * @method void setScfNamespace(string $ScfNamespace) 设置<p>SCF函数命名空间</p>
 * @method string getScfType() 获取<p>SCF函数类型</p>
 * @method void setScfType(string $ScfType) 设置<p>SCF函数类型</p>
 * @method string getServiceName() 获取<p>服务（注册中心或Kubernetes中的服务）名字</p>
 * @method void setServiceName(string $ServiceName) 设置<p>服务（注册中心或Kubernetes中的服务）名字</p>
 * @method integer getSlowStart() 获取<p>冷启动时间，单位秒</p>
 * @method void setSlowStart(integer $SlowStart) 设置<p>冷启动时间，单位秒</p>
 * @method string getSourceID() 获取<p>服务来源 ID。可通过 DescribeNativeGatewayServiceSources（查询网关服务来源实例列表）获取，或在控制台查看。</p>
 * @method void setSourceID(string $SourceID) 设置<p>服务来源 ID。可通过 DescribeNativeGatewayServiceSources（查询网关服务来源实例列表）获取，或在控制台查看。</p>
 * @method string getSourceName() 获取<p>服务来源的名字</p>
 * @method void setSourceName(string $SourceName) 设置<p>服务来源的名字</p>
 * @method string getSourceType() 获取<p>服务来源类型</p>
 * @method void setSourceType(string $SourceType) 设置<p>服务来源类型</p>
 * @method array getTargets() 获取<p>服务后端类型是IPList时提供</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTargets(array $Targets) 设置<p>服务后端类型是IPList时提供</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class KongUpstreamInfo extends AbstractModel
{
    /**
     * @var string <p>负载均衡算法，默认为 round-robin，还支持 least-connections、consistent-hashing</p>
     */
    public $Algorithm;

    /**
     * @var string <p>一致性哈希依据。取值 ip、header、cookie。仅 Algorithm 为 consistent-hashing 时有效</p>
     */
    public $HashOn;

    /**
     * @var string <p>HashOn 为 header 时的请求 Header 名称，字符为数字、大小写字母、下划线和连字符</p>
     */
    public $HashOnHeader;

    /**
     * @var string <p>HashOn 为 cookie 时的 Cookie 名称，字符为数字、大小写字母、下划线和连字符</p>
     */
    public $HashOnCookie;

    /**
     * @var string <p>HashOn 为 cookie 时的 Cookie 路径。不传时为 /，必须以 / 开头</p>
     */
    public $HashOnCookiePath;

    /**
     * @var integer <p>一致性哈希的槽位数，范围 10 到 2147483647。仅 Algorithm 为 consistent-hashing 时有效</p>
     */
    public $Slots;

    /**
     * @var integer <p>CVM弹性伸缩组端口</p>
     */
    public $AutoScalingCvmPort;

    /**
     * @var string <p>CVM 弹性伸缩组 ID，仅 UpstreamType 为 IPList 时有效。可通过弹性伸缩控制台或 DescribeAutoScalingGroups 获取，且伸缩组 VPC 须与网关 VPC 一致。</p>
     */
    public $AutoScalingGroupID;

    /**
     * @var string <p>CVM弹性伸缩组生命周期挂钩状态</p>
     */
    public $AutoScalingHookStatus;

    /**
     * @var string <p>CVM弹性伸缩组使用的CVM TAT命令状态</p>
     */
    public $AutoScalingTatCmdStatus;

    /**
     * @var string <p>upstream健康状态HEALTHY（健康）, UNHEALTHY（异常）, HEALTHCHECKS_OFF（未开启）和NONE（不支持健康检查）</p>
     */
    public $HealthStatus;

    /**
     * @var string <p>IP或域名</p>
     */
    public $Host;

    /**
     * @var string <p>命名空间</p>
     */
    public $Namespace;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>精确的服务来源类型，新建服务来源时候传入的类型</p>
     */
    public $RealSourceType;

    /**
     * @var boolean <p>云函数是否开启CAM鉴权，不填时默认为开启(true)</p>
     */
    public $ScfCamAuthEnable;

    /**
     * @var boolean <p>云函数是否开启Base64编码，默认为false</p>
     */
    public $ScfIsBase64Encoded;

    /**
     * @var boolean <p>云函数是否开启响应集成，默认为false</p>
     */
    public $ScfIsIntegratedResponse;

    /**
     * @var string <p>SCF函数名</p>
     */
    public $ScfLambdaName;

    /**
     * @var string <p>SCF函数版本</p>
     */
    public $ScfLambdaQualifier;

    /**
     * @var string <p>SCF函数命名空间</p>
     */
    public $ScfNamespace;

    /**
     * @var string <p>SCF函数类型</p>
     */
    public $ScfType;

    /**
     * @var string <p>服务（注册中心或Kubernetes中的服务）名字</p>
     */
    public $ServiceName;

    /**
     * @var integer <p>冷启动时间，单位秒</p>
     */
    public $SlowStart;

    /**
     * @var string <p>服务来源 ID。可通过 DescribeNativeGatewayServiceSources（查询网关服务来源实例列表）获取，或在控制台查看。</p>
     */
    public $SourceID;

    /**
     * @var string <p>服务来源的名字</p>
     */
    public $SourceName;

    /**
     * @var string <p>服务来源类型</p>
     */
    public $SourceType;

    /**
     * @var array <p>服务后端类型是IPList时提供</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Targets;

    /**
     * @param string $Algorithm <p>负载均衡算法，默认为 round-robin，还支持 least-connections、consistent-hashing</p>
     * @param string $HashOn <p>一致性哈希依据。取值 ip、header、cookie。仅 Algorithm 为 consistent-hashing 时有效</p>
     * @param string $HashOnHeader <p>HashOn 为 header 时的请求 Header 名称，字符为数字、大小写字母、下划线和连字符</p>
     * @param string $HashOnCookie <p>HashOn 为 cookie 时的 Cookie 名称，字符为数字、大小写字母、下划线和连字符</p>
     * @param string $HashOnCookiePath <p>HashOn 为 cookie 时的 Cookie 路径。不传时为 /，必须以 / 开头</p>
     * @param integer $Slots <p>一致性哈希的槽位数，范围 10 到 2147483647。仅 Algorithm 为 consistent-hashing 时有效</p>
     * @param integer $AutoScalingCvmPort <p>CVM弹性伸缩组端口</p>
     * @param string $AutoScalingGroupID <p>CVM 弹性伸缩组 ID，仅 UpstreamType 为 IPList 时有效。可通过弹性伸缩控制台或 DescribeAutoScalingGroups 获取，且伸缩组 VPC 须与网关 VPC 一致。</p>
     * @param string $AutoScalingHookStatus <p>CVM弹性伸缩组生命周期挂钩状态</p>
     * @param string $AutoScalingTatCmdStatus <p>CVM弹性伸缩组使用的CVM TAT命令状态</p>
     * @param string $HealthStatus <p>upstream健康状态HEALTHY（健康）, UNHEALTHY（异常）, HEALTHCHECKS_OFF（未开启）和NONE（不支持健康检查）</p>
     * @param string $Host <p>IP或域名</p>
     * @param string $Namespace <p>命名空间</p>
     * @param integer $Port <p>端口</p>
     * @param string $RealSourceType <p>精确的服务来源类型，新建服务来源时候传入的类型</p>
     * @param boolean $ScfCamAuthEnable <p>云函数是否开启CAM鉴权，不填时默认为开启(true)</p>
     * @param boolean $ScfIsBase64Encoded <p>云函数是否开启Base64编码，默认为false</p>
     * @param boolean $ScfIsIntegratedResponse <p>云函数是否开启响应集成，默认为false</p>
     * @param string $ScfLambdaName <p>SCF函数名</p>
     * @param string $ScfLambdaQualifier <p>SCF函数版本</p>
     * @param string $ScfNamespace <p>SCF函数命名空间</p>
     * @param string $ScfType <p>SCF函数类型</p>
     * @param string $ServiceName <p>服务（注册中心或Kubernetes中的服务）名字</p>
     * @param integer $SlowStart <p>冷启动时间，单位秒</p>
     * @param string $SourceID <p>服务来源 ID。可通过 DescribeNativeGatewayServiceSources（查询网关服务来源实例列表）获取，或在控制台查看。</p>
     * @param string $SourceName <p>服务来源的名字</p>
     * @param string $SourceType <p>服务来源类型</p>
     * @param array $Targets <p>服务后端类型是IPList时提供</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Algorithm",$param) and $param["Algorithm"] !== null) {
            $this->Algorithm = $param["Algorithm"];
        }

        if (array_key_exists("HashOn",$param) and $param["HashOn"] !== null) {
            $this->HashOn = $param["HashOn"];
        }

        if (array_key_exists("HashOnHeader",$param) and $param["HashOnHeader"] !== null) {
            $this->HashOnHeader = $param["HashOnHeader"];
        }

        if (array_key_exists("HashOnCookie",$param) and $param["HashOnCookie"] !== null) {
            $this->HashOnCookie = $param["HashOnCookie"];
        }

        if (array_key_exists("HashOnCookiePath",$param) and $param["HashOnCookiePath"] !== null) {
            $this->HashOnCookiePath = $param["HashOnCookiePath"];
        }

        if (array_key_exists("Slots",$param) and $param["Slots"] !== null) {
            $this->Slots = $param["Slots"];
        }

        if (array_key_exists("AutoScalingCvmPort",$param) and $param["AutoScalingCvmPort"] !== null) {
            $this->AutoScalingCvmPort = $param["AutoScalingCvmPort"];
        }

        if (array_key_exists("AutoScalingGroupID",$param) and $param["AutoScalingGroupID"] !== null) {
            $this->AutoScalingGroupID = $param["AutoScalingGroupID"];
        }

        if (array_key_exists("AutoScalingHookStatus",$param) and $param["AutoScalingHookStatus"] !== null) {
            $this->AutoScalingHookStatus = $param["AutoScalingHookStatus"];
        }

        if (array_key_exists("AutoScalingTatCmdStatus",$param) and $param["AutoScalingTatCmdStatus"] !== null) {
            $this->AutoScalingTatCmdStatus = $param["AutoScalingTatCmdStatus"];
        }

        if (array_key_exists("HealthStatus",$param) and $param["HealthStatus"] !== null) {
            $this->HealthStatus = $param["HealthStatus"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("RealSourceType",$param) and $param["RealSourceType"] !== null) {
            $this->RealSourceType = $param["RealSourceType"];
        }

        if (array_key_exists("ScfCamAuthEnable",$param) and $param["ScfCamAuthEnable"] !== null) {
            $this->ScfCamAuthEnable = $param["ScfCamAuthEnable"];
        }

        if (array_key_exists("ScfIsBase64Encoded",$param) and $param["ScfIsBase64Encoded"] !== null) {
            $this->ScfIsBase64Encoded = $param["ScfIsBase64Encoded"];
        }

        if (array_key_exists("ScfIsIntegratedResponse",$param) and $param["ScfIsIntegratedResponse"] !== null) {
            $this->ScfIsIntegratedResponse = $param["ScfIsIntegratedResponse"];
        }

        if (array_key_exists("ScfLambdaName",$param) and $param["ScfLambdaName"] !== null) {
            $this->ScfLambdaName = $param["ScfLambdaName"];
        }

        if (array_key_exists("ScfLambdaQualifier",$param) and $param["ScfLambdaQualifier"] !== null) {
            $this->ScfLambdaQualifier = $param["ScfLambdaQualifier"];
        }

        if (array_key_exists("ScfNamespace",$param) and $param["ScfNamespace"] !== null) {
            $this->ScfNamespace = $param["ScfNamespace"];
        }

        if (array_key_exists("ScfType",$param) and $param["ScfType"] !== null) {
            $this->ScfType = $param["ScfType"];
        }

        if (array_key_exists("ServiceName",$param) and $param["ServiceName"] !== null) {
            $this->ServiceName = $param["ServiceName"];
        }

        if (array_key_exists("SlowStart",$param) and $param["SlowStart"] !== null) {
            $this->SlowStart = $param["SlowStart"];
        }

        if (array_key_exists("SourceID",$param) and $param["SourceID"] !== null) {
            $this->SourceID = $param["SourceID"];
        }

        if (array_key_exists("SourceName",$param) and $param["SourceName"] !== null) {
            $this->SourceName = $param["SourceName"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("Targets",$param) and $param["Targets"] !== null) {
            $this->Targets = [];
            foreach ($param["Targets"] as $key => $value){
                $obj = new KongTarget();
                $obj->deserialize($value);
                array_push($this->Targets, $obj);
            }
        }
    }
}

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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云函数与 Agent 各指标时序集合（按 Metrics 参数按需返回）
 *
 * @method array getRequestCount() 获取<p>调用次数时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRequestCount(array $RequestCount) 设置<p>调用次数时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDuration() 获取<p>执行时长（ms）时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDuration(array $Duration) 设置<p>执行时长（ms）时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getMemUsage() 获取<p>内存占用时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemUsage(array $MemUsage) 设置<p>内存占用时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getMemDuration() 获取<p>资源使用量时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemDuration(array $MemDuration) 设置<p>资源使用量时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getStatusCode() 获取<p>状态码分布时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatusCode(array $StatusCode) 设置<p>状态码分布时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPathTop() 获取<p>请求路径 Top 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPathTop(array $PathTop) 设置<p>请求路径 Top 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getErrorRate() 获取<p>错误率时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorRate(array $ErrorRate) 设置<p>错误率时序</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CloudFunctionMetricsSeries extends AbstractModel
{
    /**
     * @var array <p>调用次数时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RequestCount;

    /**
     * @var array <p>执行时长（ms）时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Duration;

    /**
     * @var array <p>内存占用时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MemUsage;

    /**
     * @var array <p>资源使用量时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MemDuration;

    /**
     * @var array <p>状态码分布时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StatusCode;

    /**
     * @var array <p>请求路径 Top 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PathTop;

    /**
     * @var array <p>错误率时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorRate;

    /**
     * @param array $RequestCount <p>调用次数时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Duration <p>执行时长（ms）时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $MemUsage <p>内存占用时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $MemDuration <p>资源使用量时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $StatusCode <p>状态码分布时序</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $PathTop <p>请求路径 Top 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ErrorRate <p>错误率时序</p>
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
        if (array_key_exists("RequestCount",$param) and $param["RequestCount"] !== null) {
            $this->RequestCount = [];
            foreach ($param["RequestCount"] as $key => $value){
                $obj = new CloudFunctionRequestCountPoint();
                $obj->deserialize($value);
                array_push($this->RequestCount, $obj);
            }
        }

        if (array_key_exists("Duration",$param) and $param["Duration"] !== null) {
            $this->Duration = [];
            foreach ($param["Duration"] as $key => $value){
                $obj = new CloudFunctionMaxAvgPoint();
                $obj->deserialize($value);
                array_push($this->Duration, $obj);
            }
        }

        if (array_key_exists("MemUsage",$param) and $param["MemUsage"] !== null) {
            $this->MemUsage = [];
            foreach ($param["MemUsage"] as $key => $value){
                $obj = new CloudFunctionMaxAvgPoint();
                $obj->deserialize($value);
                array_push($this->MemUsage, $obj);
            }
        }

        if (array_key_exists("MemDuration",$param) and $param["MemDuration"] !== null) {
            $this->MemDuration = [];
            foreach ($param["MemDuration"] as $key => $value){
                $obj = new CloudFunctionMemDurationPoint();
                $obj->deserialize($value);
                array_push($this->MemDuration, $obj);
            }
        }

        if (array_key_exists("StatusCode",$param) and $param["StatusCode"] !== null) {
            $this->StatusCode = [];
            foreach ($param["StatusCode"] as $key => $value){
                $obj = new CloudFunctionStatusCodePoint();
                $obj->deserialize($value);
                array_push($this->StatusCode, $obj);
            }
        }

        if (array_key_exists("PathTop",$param) and $param["PathTop"] !== null) {
            $this->PathTop = [];
            foreach ($param["PathTop"] as $key => $value){
                $obj = new CloudFunctionPathTopItem();
                $obj->deserialize($value);
                array_push($this->PathTop, $obj);
            }
        }

        if (array_key_exists("ErrorRate",$param) and $param["ErrorRate"] !== null) {
            $this->ErrorRate = [];
            foreach ($param["ErrorRate"] as $key => $value){
                $obj = new CloudFunctionErrorRatePoint();
                $obj->deserialize($value);
                array_push($this->ErrorRate, $obj);
            }
        }
    }
}

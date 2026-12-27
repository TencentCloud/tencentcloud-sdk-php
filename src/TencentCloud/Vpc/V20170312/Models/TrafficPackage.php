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
 * 流量包信息描述类型
 *
 * @method string getTrafficPackageId() 获取<p>流量包唯一ID</p>
 * @method void setTrafficPackageId(string $TrafficPackageId) 设置<p>流量包唯一ID</p>
 * @method string getTrafficPackageName() 获取<p>流量包名称</p>
 * @method void setTrafficPackageName(string $TrafficPackageName) 设置<p>流量包名称</p>
 * @method float getTotalAmount() 获取<p>流量包总量，单位GB</p>
 * @method void setTotalAmount(float $TotalAmount) 设置<p>流量包总量，单位GB</p>
 * @method float getRemainingAmount() 获取<p>流量包剩余量，单位GB</p>
 * @method void setRemainingAmount(float $RemainingAmount) 设置<p>流量包剩余量，单位GB</p>
 * @method string getStatus() 获取<p>流量包状态，可能的值有: AVAILABLE-可用状态， EXPIRED-已过期， EXHAUSTED-已用完， REFUNDED-已退还， DELETED-已删除</p>
 * @method void setStatus(string $Status) 设置<p>流量包状态，可能的值有: AVAILABLE-可用状态， EXPIRED-已过期， EXHAUSTED-已用完， REFUNDED-已退还， DELETED-已删除</p>
 * @method string getCreatedTime() 获取<p>流量包创建时间</p>
 * @method void setCreatedTime(string $CreatedTime) 设置<p>流量包创建时间</p>
 * @method string getDeadline() 获取<p>流量包截止时间</p>
 * @method void setDeadline(string $Deadline) 设置<p>流量包截止时间</p>
 * @method float getUsedAmount() 获取<p>已使用的流量，单位GB</p>
 * @method void setUsedAmount(float $UsedAmount) 设置<p>已使用的流量，单位GB</p>
 * @method array getTagSet() 获取<p>流量包标签</p>
 * @method void setTagSet(array $TagSet) 设置<p>流量包标签</p>
 * @method string getDeductType() 获取<p>区分闲时流量包与全时流量包</p>
 * @method void setDeductType(string $DeductType) 设置<p>区分闲时流量包与全时流量包</p>
 */
class TrafficPackage extends AbstractModel
{
    /**
     * @var string <p>流量包唯一ID</p>
     */
    public $TrafficPackageId;

    /**
     * @var string <p>流量包名称</p>
     */
    public $TrafficPackageName;

    /**
     * @var float <p>流量包总量，单位GB</p>
     */
    public $TotalAmount;

    /**
     * @var float <p>流量包剩余量，单位GB</p>
     */
    public $RemainingAmount;

    /**
     * @var string <p>流量包状态，可能的值有: AVAILABLE-可用状态， EXPIRED-已过期， EXHAUSTED-已用完， REFUNDED-已退还， DELETED-已删除</p>
     */
    public $Status;

    /**
     * @var string <p>流量包创建时间</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>流量包截止时间</p>
     */
    public $Deadline;

    /**
     * @var float <p>已使用的流量，单位GB</p>
     */
    public $UsedAmount;

    /**
     * @var array <p>流量包标签</p>
     */
    public $TagSet;

    /**
     * @var string <p>区分闲时流量包与全时流量包</p>
     */
    public $DeductType;

    /**
     * @param string $TrafficPackageId <p>流量包唯一ID</p>
     * @param string $TrafficPackageName <p>流量包名称</p>
     * @param float $TotalAmount <p>流量包总量，单位GB</p>
     * @param float $RemainingAmount <p>流量包剩余量，单位GB</p>
     * @param string $Status <p>流量包状态，可能的值有: AVAILABLE-可用状态， EXPIRED-已过期， EXHAUSTED-已用完， REFUNDED-已退还， DELETED-已删除</p>
     * @param string $CreatedTime <p>流量包创建时间</p>
     * @param string $Deadline <p>流量包截止时间</p>
     * @param float $UsedAmount <p>已使用的流量，单位GB</p>
     * @param array $TagSet <p>流量包标签</p>
     * @param string $DeductType <p>区分闲时流量包与全时流量包</p>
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
        if (array_key_exists("TrafficPackageId",$param) and $param["TrafficPackageId"] !== null) {
            $this->TrafficPackageId = $param["TrafficPackageId"];
        }

        if (array_key_exists("TrafficPackageName",$param) and $param["TrafficPackageName"] !== null) {
            $this->TrafficPackageName = $param["TrafficPackageName"];
        }

        if (array_key_exists("TotalAmount",$param) and $param["TotalAmount"] !== null) {
            $this->TotalAmount = $param["TotalAmount"];
        }

        if (array_key_exists("RemainingAmount",$param) and $param["RemainingAmount"] !== null) {
            $this->RemainingAmount = $param["RemainingAmount"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("Deadline",$param) and $param["Deadline"] !== null) {
            $this->Deadline = $param["Deadline"];
        }

        if (array_key_exists("UsedAmount",$param) and $param["UsedAmount"] !== null) {
            $this->UsedAmount = $param["UsedAmount"];
        }

        if (array_key_exists("TagSet",$param) and $param["TagSet"] !== null) {
            $this->TagSet = [];
            foreach ($param["TagSet"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->TagSet, $obj);
            }
        }

        if (array_key_exists("DeductType",$param) and $param["DeductType"] !== null) {
            $this->DeductType = $param["DeductType"];
        }
    }
}

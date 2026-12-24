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
 * 单条日志分析权益明细
 *
 * @method string getItemType() 获取权益类型，枚举值：paid 付费订单、granted 赠送权益
 * @method void setItemType(string $ItemType) 设置权益类型，枚举值：paid 付费订单、granted 赠送权益
 * @method integer getLogStorage() 获取日志存储量(GB)
 * @method void setLogStorage(integer $LogStorage) 设置日志存储量(GB)
 * @method integer getLogIngestion() 获取日志采集量(GB)
 * @method void setLogIngestion(integer $LogIngestion) 设置日志采集量(GB)
 * @method string getBeginTime() 获取权益生效时间
 * @method void setBeginTime(string $BeginTime) 设置权益生效时间
 * @method string getEndTime() 获取权益到期时间
 * @method void setEndTime(string $EndTime) 设置权益到期时间
 * @method integer getOrderStatus() 获取订单状态，枚举值：0 未购买、1 正常、2 隔离、3 销毁
 * @method void setOrderStatus(integer $OrderStatus) 设置订单状态，枚举值：0 未购买、1 正常、2 隔离、3 销毁
 * @method integer getPayMode() 获取支付模式，枚举值：0 后付费、1 预付费
 * @method void setPayMode(integer $PayMode) 设置支付模式，枚举值：0 后付费、1 预付费
 * @method integer getAutoRenew() 获取自动续费标志，枚举值：0 未设置、1 自动续费、2 不自动续费（赠送权益恒为 0）
 * @method void setAutoRenew(integer $AutoRenew) 设置自动续费标志，枚举值：0 未设置、1 自动续费、2 不自动续费（赠送权益恒为 0）
 * @method integer getTimeSpan() 获取购买时长
 * @method void setTimeSpan(integer $TimeSpan) 设置购买时长
 * @method string getTimeUnit() 获取时长单位
 * @method void setTimeUnit(string $TimeUnit) 设置时长单位
 * @method string getResourceId() 获取资源ID
 * @method void setResourceId(string $ResourceId) 设置资源ID
 */
class LogAnalysisPayItem extends AbstractModel
{
    /**
     * @var string 权益类型，枚举值：paid 付费订单、granted 赠送权益
     */
    public $ItemType;

    /**
     * @var integer 日志存储量(GB)
     */
    public $LogStorage;

    /**
     * @var integer 日志采集量(GB)
     */
    public $LogIngestion;

    /**
     * @var string 权益生效时间
     */
    public $BeginTime;

    /**
     * @var string 权益到期时间
     */
    public $EndTime;

    /**
     * @var integer 订单状态，枚举值：0 未购买、1 正常、2 隔离、3 销毁
     */
    public $OrderStatus;

    /**
     * @var integer 支付模式，枚举值：0 后付费、1 预付费
     */
    public $PayMode;

    /**
     * @var integer 自动续费标志，枚举值：0 未设置、1 自动续费、2 不自动续费（赠送权益恒为 0）
     */
    public $AutoRenew;

    /**
     * @var integer 购买时长
     */
    public $TimeSpan;

    /**
     * @var string 时长单位
     */
    public $TimeUnit;

    /**
     * @var string 资源ID
     */
    public $ResourceId;

    /**
     * @param string $ItemType 权益类型，枚举值：paid 付费订单、granted 赠送权益
     * @param integer $LogStorage 日志存储量(GB)
     * @param integer $LogIngestion 日志采集量(GB)
     * @param string $BeginTime 权益生效时间
     * @param string $EndTime 权益到期时间
     * @param integer $OrderStatus 订单状态，枚举值：0 未购买、1 正常、2 隔离、3 销毁
     * @param integer $PayMode 支付模式，枚举值：0 后付费、1 预付费
     * @param integer $AutoRenew 自动续费标志，枚举值：0 未设置、1 自动续费、2 不自动续费（赠送权益恒为 0）
     * @param integer $TimeSpan 购买时长
     * @param string $TimeUnit 时长单位
     * @param string $ResourceId 资源ID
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
        if (array_key_exists("ItemType",$param) and $param["ItemType"] !== null) {
            $this->ItemType = $param["ItemType"];
        }

        if (array_key_exists("LogStorage",$param) and $param["LogStorage"] !== null) {
            $this->LogStorage = $param["LogStorage"];
        }

        if (array_key_exists("LogIngestion",$param) and $param["LogIngestion"] !== null) {
            $this->LogIngestion = $param["LogIngestion"];
        }

        if (array_key_exists("BeginTime",$param) and $param["BeginTime"] !== null) {
            $this->BeginTime = $param["BeginTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("OrderStatus",$param) and $param["OrderStatus"] !== null) {
            $this->OrderStatus = $param["OrderStatus"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("AutoRenew",$param) and $param["AutoRenew"] !== null) {
            $this->AutoRenew = $param["AutoRenew"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("TimeUnit",$param) and $param["TimeUnit"] !== null) {
            $this->TimeUnit = $param["TimeUnit"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}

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
 * DescribeNatGatewayFlowMonitorDetail请求参数结构体
 *
 * @method string getTimePoint() 获取<p>时间点。表示要查询的时刻。聚合粒度为60、300时，会查询最近一个整分钟开始的聚合周期；聚合粒度为3600时，会查询最近一个整点开始的聚合周期；聚合粒度为86400时，会查询最近一个整天开始的聚合周期。形如：<code>2019-03-24T10:51:23+08:00</code>。</p>
 * @method void setTimePoint(string $TimePoint) 设置<p>时间点。表示要查询的时刻。聚合粒度为60、300时，会查询最近一个整分钟开始的聚合周期；聚合粒度为3600时，会查询最近一个整点开始的聚合周期；聚合粒度为86400时，会查询最近一个整天开始的聚合周期。形如：<code>2019-03-24T10:51:23+08:00</code>。</p>
 * @method string getNatGatewayId() 获取<p>NAT网关的ID，形如：<code>nat-ig8xpno8</code>。</p>
 * @method void setNatGatewayId(string $NatGatewayId) 设置<p>NAT网关的ID，形如：<code>nat-ig8xpno8</code>。</p>
 * @method integer getTopN() 获取<p>展示排序靠前的数据。默认值：10，表示默认展示排序前 10 的数据。最大值：100。</p>
 * @method void setTopN(integer $TopN) 设置<p>展示排序靠前的数据。默认值：10，表示默认展示排序前 10 的数据。最大值：100。</p>
 * @method string getPrivateIpAddress() 获取<p>VPC内部IPv4地址，精确匹配</p>
 * @method void setPrivateIpAddress(string $PrivateIpAddress) 设置<p>VPC内部IPv4地址，精确匹配</p>
 * @method string getOrderField() 获取<p>排序字段。支持：入包量<code>InPkg</code>、出包量<code>OutPkg</code>、入流量<code>InTraffic</code>、出流量<code>OutTraffic</code>，标准型nat额外支持 并发连接数<code>ConcurrentConnectionCount</code> 、新建连接速率<code>NewConnectionRate</code>。默认值<code>OutTraffic</code>。</p>
 * @method void setOrderField(string $OrderField) 设置<p>排序字段。支持：入包量<code>InPkg</code>、出包量<code>OutPkg</code>、入流量<code>InTraffic</code>、出流量<code>OutTraffic</code>，标准型nat额外支持 并发连接数<code>ConcurrentConnectionCount</code> 、新建连接速率<code>NewConnectionRate</code>。默认值<code>OutTraffic</code>。</p>
 * @method integer getAggregationTimeRange() 获取<p>聚合时间粒度。支持：60、300、3600、86400，即按照1分钟、5分钟、1小时、1天进行聚合查询。</p>
 * @method void setAggregationTimeRange(integer $AggregationTimeRange) 设置<p>聚合时间粒度。支持：60、300、3600、86400，即按照1分钟、5分钟、1小时、1天进行聚合查询。</p>
 * @method boolean getAllMetricMode() 获取<p>是否查询全部指标。默认值：True，表示查询全部指标。</p>
 * @method void setAllMetricMode(boolean $AllMetricMode) 设置<p>是否查询全部指标。默认值：True，表示查询全部指标。</p>
 */
class DescribeNatGatewayFlowMonitorDetailRequest extends AbstractModel
{
    /**
     * @var string <p>时间点。表示要查询的时刻。聚合粒度为60、300时，会查询最近一个整分钟开始的聚合周期；聚合粒度为3600时，会查询最近一个整点开始的聚合周期；聚合粒度为86400时，会查询最近一个整天开始的聚合周期。形如：<code>2019-03-24T10:51:23+08:00</code>。</p>
     */
    public $TimePoint;

    /**
     * @var string <p>NAT网关的ID，形如：<code>nat-ig8xpno8</code>。</p>
     */
    public $NatGatewayId;

    /**
     * @var integer <p>展示排序靠前的数据。默认值：10，表示默认展示排序前 10 的数据。最大值：100。</p>
     */
    public $TopN;

    /**
     * @var string <p>VPC内部IPv4地址，精确匹配</p>
     */
    public $PrivateIpAddress;

    /**
     * @var string <p>排序字段。支持：入包量<code>InPkg</code>、出包量<code>OutPkg</code>、入流量<code>InTraffic</code>、出流量<code>OutTraffic</code>，标准型nat额外支持 并发连接数<code>ConcurrentConnectionCount</code> 、新建连接速率<code>NewConnectionRate</code>。默认值<code>OutTraffic</code>。</p>
     */
    public $OrderField;

    /**
     * @var integer <p>聚合时间粒度。支持：60、300、3600、86400，即按照1分钟、5分钟、1小时、1天进行聚合查询。</p>
     */
    public $AggregationTimeRange;

    /**
     * @var boolean <p>是否查询全部指标。默认值：True，表示查询全部指标。</p>
     */
    public $AllMetricMode;

    /**
     * @param string $TimePoint <p>时间点。表示要查询的时刻。聚合粒度为60、300时，会查询最近一个整分钟开始的聚合周期；聚合粒度为3600时，会查询最近一个整点开始的聚合周期；聚合粒度为86400时，会查询最近一个整天开始的聚合周期。形如：<code>2019-03-24T10:51:23+08:00</code>。</p>
     * @param string $NatGatewayId <p>NAT网关的ID，形如：<code>nat-ig8xpno8</code>。</p>
     * @param integer $TopN <p>展示排序靠前的数据。默认值：10，表示默认展示排序前 10 的数据。最大值：100。</p>
     * @param string $PrivateIpAddress <p>VPC内部IPv4地址，精确匹配</p>
     * @param string $OrderField <p>排序字段。支持：入包量<code>InPkg</code>、出包量<code>OutPkg</code>、入流量<code>InTraffic</code>、出流量<code>OutTraffic</code>，标准型nat额外支持 并发连接数<code>ConcurrentConnectionCount</code> 、新建连接速率<code>NewConnectionRate</code>。默认值<code>OutTraffic</code>。</p>
     * @param integer $AggregationTimeRange <p>聚合时间粒度。支持：60、300、3600、86400，即按照1分钟、5分钟、1小时、1天进行聚合查询。</p>
     * @param boolean $AllMetricMode <p>是否查询全部指标。默认值：True，表示查询全部指标。</p>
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
        if (array_key_exists("TimePoint",$param) and $param["TimePoint"] !== null) {
            $this->TimePoint = $param["TimePoint"];
        }

        if (array_key_exists("NatGatewayId",$param) and $param["NatGatewayId"] !== null) {
            $this->NatGatewayId = $param["NatGatewayId"];
        }

        if (array_key_exists("TopN",$param) and $param["TopN"] !== null) {
            $this->TopN = $param["TopN"];
        }

        if (array_key_exists("PrivateIpAddress",$param) and $param["PrivateIpAddress"] !== null) {
            $this->PrivateIpAddress = $param["PrivateIpAddress"];
        }

        if (array_key_exists("OrderField",$param) and $param["OrderField"] !== null) {
            $this->OrderField = $param["OrderField"];
        }

        if (array_key_exists("AggregationTimeRange",$param) and $param["AggregationTimeRange"] !== null) {
            $this->AggregationTimeRange = $param["AggregationTimeRange"];
        }

        if (array_key_exists("AllMetricMode",$param) and $param["AllMetricMode"] !== null) {
            $this->AllMetricMode = $param["AllMetricMode"];
        }
    }
}

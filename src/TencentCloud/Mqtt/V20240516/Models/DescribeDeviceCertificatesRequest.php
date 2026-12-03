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
namespace TencentCloud\Mqtt\V20240516\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeDeviceCertificates请求参数结构体
 *
 * @method string getInstanceId() 获取<p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
 * @method array getFilters() 获取<p>支持搜索参数<br>ClientId：客户端id，根据实际业务使用获取<br>CaSn：所属的CA证书ID号 可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">查询集群CA证书列表</a> 或者实际业务使用获取<br>DeviceCertificateSn：设备证书ID号 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>DeviceCertificateCn：设备证书CN 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>OrganizationalUnit：证书OU<br>NotAfterEnd：过期时间小于等于指定时间的证书<br>NotAfterStart：过期时间大于等于指定时间的证书<br>Status：设备证书状态     ACTIVE（激活）； INACTIVE（未激活）REVOKED（吊销）；PENDING_ACTIVATION（注册待激活）</p>
 * @method void setFilters(array $Filters) 设置<p>支持搜索参数<br>ClientId：客户端id，根据实际业务使用获取<br>CaSn：所属的CA证书ID号 可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">查询集群CA证书列表</a> 或者实际业务使用获取<br>DeviceCertificateSn：设备证书ID号 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>DeviceCertificateCn：设备证书CN 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>OrganizationalUnit：证书OU<br>NotAfterEnd：过期时间小于等于指定时间的证书<br>NotAfterStart：过期时间大于等于指定时间的证书<br>Status：设备证书状态     ACTIVE（激活）； INACTIVE（未激活）REVOKED（吊销）；PENDING_ACTIVATION（注册待激活）</p>
 * @method integer getLimit() 获取<p>分页limit，默认20，最大100</p>
 * @method void setLimit(integer $Limit) 设置<p>分页limit，默认20，最大100</p>
 * @method integer getOffset() 获取<p>分页偏移量，默认0</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，默认0</p>
 * @method string getOrderBy() 获取<p>排序规则<br>    CREATE_TIME_DESC, 创建时间降序<br>    CREATE_TIME_ASC,创建时间升序<br>    UPDATE_TIME_DESC,更新时间降序<br>    UPDATE_TIME_ASC,更新时间升序</p>
 * @method void setOrderBy(string $OrderBy) 设置<p>排序规则<br>    CREATE_TIME_DESC, 创建时间降序<br>    CREATE_TIME_ASC,创建时间升序<br>    UPDATE_TIME_DESC,更新时间降序<br>    UPDATE_TIME_ASC,更新时间升序</p>
 */
class DescribeDeviceCertificatesRequest extends AbstractModel
{
    /**
     * @var string <p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
     */
    public $InstanceId;

    /**
     * @var array <p>支持搜索参数<br>ClientId：客户端id，根据实际业务使用获取<br>CaSn：所属的CA证书ID号 可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">查询集群CA证书列表</a> 或者实际业务使用获取<br>DeviceCertificateSn：设备证书ID号 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>DeviceCertificateCn：设备证书CN 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>OrganizationalUnit：证书OU<br>NotAfterEnd：过期时间小于等于指定时间的证书<br>NotAfterStart：过期时间大于等于指定时间的证书<br>Status：设备证书状态     ACTIVE（激活）； INACTIVE（未激活）REVOKED（吊销）；PENDING_ACTIVATION（注册待激活）</p>
     */
    public $Filters;

    /**
     * @var integer <p>分页limit，默认20，最大100</p>
     */
    public $Limit;

    /**
     * @var integer <p>分页偏移量，默认0</p>
     */
    public $Offset;

    /**
     * @var string <p>排序规则<br>    CREATE_TIME_DESC, 创建时间降序<br>    CREATE_TIME_ASC,创建时间升序<br>    UPDATE_TIME_DESC,更新时间降序<br>    UPDATE_TIME_ASC,更新时间升序</p>
     */
    public $OrderBy;

    /**
     * @param string $InstanceId <p>腾讯云MQTT实例ID，从 <a href="https://cloud.tencent.com/document/api/1778/111029">DescribeInstanceList</a>接口或控制台获得。</p>
     * @param array $Filters <p>支持搜索参数<br>ClientId：客户端id，根据实际业务使用获取<br>CaSn：所属的CA证书ID号 可以从 <a href="https://cloud.tencent.com/document/api/1778/116206">查询集群CA证书列表</a> 或者实际业务使用获取<br>DeviceCertificateSn：设备证书ID号 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>DeviceCertificateCn：设备证书CN 可从<a href="https://cloud.tencent.com/document/api/1778/113748">查询设备证书详情</a> 获取<br>OrganizationalUnit：证书OU<br>NotAfterEnd：过期时间小于等于指定时间的证书<br>NotAfterStart：过期时间大于等于指定时间的证书<br>Status：设备证书状态     ACTIVE（激活）； INACTIVE（未激活）REVOKED（吊销）；PENDING_ACTIVATION（注册待激活）</p>
     * @param integer $Limit <p>分页limit，默认20，最大100</p>
     * @param integer $Offset <p>分页偏移量，默认0</p>
     * @param string $OrderBy <p>排序规则<br>    CREATE_TIME_DESC, 创建时间降序<br>    CREATE_TIME_ASC,创建时间升序<br>    UPDATE_TIME_DESC,更新时间降序<br>    UPDATE_TIME_ASC,更新时间升序</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("OrderBy",$param) and $param["OrderBy"] !== null) {
            $this->OrderBy = $param["OrderBy"];
        }
    }
}

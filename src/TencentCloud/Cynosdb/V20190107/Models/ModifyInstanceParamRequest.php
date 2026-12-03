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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyInstanceParam请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
 * @method array getInstanceIds() 获取<p>实例ID</p>
 * @method void setInstanceIds(array $InstanceIds) 设置<p>实例ID</p>
 * @method array getClusterParamList() 获取<p>集群参数列表，例如 [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}]</p>
 * @method void setClusterParamList(array $ClusterParamList) 设置<p>集群参数列表，例如 [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}]</p>
 * @method array getInstanceParamList() 获取<p>实例参数列表，例如[{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}]</p>
 * @method void setInstanceParamList(array $InstanceParamList) 设置<p>实例参数列表，例如[{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}]</p>
 * @method string getIsInMaintainPeriod() 获取<p>yes：在运维时间窗内修改，no：立即执行（默认值）</p>
 * @method void setIsInMaintainPeriod(string $IsInMaintainPeriod) 设置<p>yes：在运维时间窗内修改，no：立即执行（默认值）</p>
 */
class ModifyInstanceParamRequest extends AbstractModel
{
    /**
     * @var string <p>集群ID</p>
     */
    public $ClusterId;

    /**
     * @var array <p>实例ID</p>
     */
    public $InstanceIds;

    /**
     * @var array <p>集群参数列表，例如 [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}]</p>
     */
    public $ClusterParamList;

    /**
     * @var array <p>实例参数列表，例如[{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}]</p>
     */
    public $InstanceParamList;

    /**
     * @var string <p>yes：在运维时间窗内修改，no：立即执行（默认值）</p>
     */
    public $IsInMaintainPeriod;

    /**
     * @param string $ClusterId <p>集群ID</p>
     * @param array $InstanceIds <p>实例ID</p>
     * @param array $ClusterParamList <p>集群参数列表，例如 [{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;auto_increment_increment&quot;}]</p>
     * @param array $InstanceParamList <p>实例参数列表，例如[{           &quot;CurrentValue&quot;:&quot;2&quot;,        &quot;ParamName&quot;:&quot;innodb_stats_transient_sample_pages&quot;}]</p>
     * @param string $IsInMaintainPeriod <p>yes：在运维时间窗内修改，no：立即执行（默认值）</p>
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
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("ClusterParamList",$param) and $param["ClusterParamList"] !== null) {
            $this->ClusterParamList = [];
            foreach ($param["ClusterParamList"] as $key => $value){
                $obj = new ModifyParamItem();
                $obj->deserialize($value);
                array_push($this->ClusterParamList, $obj);
            }
        }

        if (array_key_exists("InstanceParamList",$param) and $param["InstanceParamList"] !== null) {
            $this->InstanceParamList = [];
            foreach ($param["InstanceParamList"] as $key => $value){
                $obj = new ModifyParamItem();
                $obj->deserialize($value);
                array_push($this->InstanceParamList, $obj);
            }
        }

        if (array_key_exists("IsInMaintainPeriod",$param) and $param["IsInMaintainPeriod"] !== null) {
            $this->IsInMaintainPeriod = $param["IsInMaintainPeriod"];
        }
    }
}

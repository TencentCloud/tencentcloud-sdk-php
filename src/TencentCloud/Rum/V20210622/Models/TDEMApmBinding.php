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
namespace TencentCloud\Rum\V20210622\Models;
use TencentCloud\Common\AbstractModel;

/**
 * APM绑定参数
 *
 * @method integer getId() 获取<p>序号</p>
 * @method void setId(integer $Id) 设置<p>序号</p>
 * @method integer getApmRegionId() 获取<p>apm实例所在的地域ID</p>
 * @method void setApmRegionId(integer $ApmRegionId) 设置<p>apm实例所在的地域ID</p>
 * @method string getApmRegion() 获取<p>apm实例所在的地域</p>
 * @method void setApmRegion(string $ApmRegion) 设置<p>apm实例所在的地域</p>
 * @method string getApmInstanceId() 获取<p>apm实例ID</p>
 * @method void setApmInstanceId(string $ApmInstanceId) 设置<p>apm实例ID</p>
 * @method string getApmInstanceName() 获取<p>apm实例名称</p>
 * @method void setApmInstanceName(string $ApmInstanceName) 设置<p>apm实例名称</p>
 */
class TDEMApmBinding extends AbstractModel
{
    /**
     * @var integer <p>序号</p>
     */
    public $Id;

    /**
     * @var integer <p>apm实例所在的地域ID</p>
     */
    public $ApmRegionId;

    /**
     * @var string <p>apm实例所在的地域</p>
     */
    public $ApmRegion;

    /**
     * @var string <p>apm实例ID</p>
     */
    public $ApmInstanceId;

    /**
     * @var string <p>apm实例名称</p>
     */
    public $ApmInstanceName;

    /**
     * @param integer $Id <p>序号</p>
     * @param integer $ApmRegionId <p>apm实例所在的地域ID</p>
     * @param string $ApmRegion <p>apm实例所在的地域</p>
     * @param string $ApmInstanceId <p>apm实例ID</p>
     * @param string $ApmInstanceName <p>apm实例名称</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("ApmRegionId",$param) and $param["ApmRegionId"] !== null) {
            $this->ApmRegionId = $param["ApmRegionId"];
        }

        if (array_key_exists("ApmRegion",$param) and $param["ApmRegion"] !== null) {
            $this->ApmRegion = $param["ApmRegion"];
        }

        if (array_key_exists("ApmInstanceId",$param) and $param["ApmInstanceId"] !== null) {
            $this->ApmInstanceId = $param["ApmInstanceId"];
        }

        if (array_key_exists("ApmInstanceName",$param) and $param["ApmInstanceName"] !== null) {
            $this->ApmInstanceName = $param["ApmInstanceName"];
        }
    }
}

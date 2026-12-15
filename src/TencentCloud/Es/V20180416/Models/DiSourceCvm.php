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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据接入cvm数据源
 *
 * @method string getVpcId() 获取<p>数据源所属vpc id，创建后不允许修改</p>
 * @method void setVpcId(string $VpcId) 设置<p>数据源所属vpc id，创建后不允许修改</p>
 * @method array getCvmIds() 获取<p>cvm列表</p>
 * @method void setCvmIds(array $CvmIds) 设置<p>cvm列表</p>
 * @method array getLogPaths() 获取<p>采集路径列表，支持通配符</p>
 * @method void setLogPaths(array $LogPaths) 设置<p>采集路径列表，支持通配符</p>
 */
class DiSourceCvm extends AbstractModel
{
    /**
     * @var string <p>数据源所属vpc id，创建后不允许修改</p>
     */
    public $VpcId;

    /**
     * @var array <p>cvm列表</p>
     */
    public $CvmIds;

    /**
     * @var array <p>采集路径列表，支持通配符</p>
     */
    public $LogPaths;

    /**
     * @param string $VpcId <p>数据源所属vpc id，创建后不允许修改</p>
     * @param array $CvmIds <p>cvm列表</p>
     * @param array $LogPaths <p>采集路径列表，支持通配符</p>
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("CvmIds",$param) and $param["CvmIds"] !== null) {
            $this->CvmIds = $param["CvmIds"];
        }

        if (array_key_exists("LogPaths",$param) and $param["LogPaths"] !== null) {
            $this->LogPaths = $param["LogPaths"];
        }
    }
}

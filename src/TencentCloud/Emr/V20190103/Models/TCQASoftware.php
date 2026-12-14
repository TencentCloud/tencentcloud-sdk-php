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
namespace TencentCloud\Emr\V20190103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * TcqaSoftware
 *
 * @method string getSoftName() 获取<p>软件名称</p>
 * @method void setSoftName(string $SoftName) 设置<p>软件名称</p>
 * @method string getSpaceId() 获取<p>加速空间ID</p>
 * @method void setSpaceId(string $SpaceId) 设置<p>加速空间ID</p>
 * @method string getSpaceName() 获取<p>加速空间名称</p>
 * @method void setSpaceName(string $SpaceName) 设置<p>加速空间名称</p>
 * @method integer getCapacity() 获取<p>容量大小</p>
 * @method void setCapacity(integer $Capacity) 设置<p>容量大小</p>
 */
class TCQASoftware extends AbstractModel
{
    /**
     * @var string <p>软件名称</p>
     */
    public $SoftName;

    /**
     * @var string <p>加速空间ID</p>
     */
    public $SpaceId;

    /**
     * @var string <p>加速空间名称</p>
     */
    public $SpaceName;

    /**
     * @var integer <p>容量大小</p>
     */
    public $Capacity;

    /**
     * @param string $SoftName <p>软件名称</p>
     * @param string $SpaceId <p>加速空间ID</p>
     * @param string $SpaceName <p>加速空间名称</p>
     * @param integer $Capacity <p>容量大小</p>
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
        if (array_key_exists("SoftName",$param) and $param["SoftName"] !== null) {
            $this->SoftName = $param["SoftName"];
        }

        if (array_key_exists("SpaceId",$param) and $param["SpaceId"] !== null) {
            $this->SpaceId = $param["SpaceId"];
        }

        if (array_key_exists("SpaceName",$param) and $param["SpaceName"] !== null) {
            $this->SpaceName = $param["SpaceName"];
        }

        if (array_key_exists("Capacity",$param) and $param["Capacity"] !== null) {
            $this->Capacity = $param["Capacity"];
        }
    }
}

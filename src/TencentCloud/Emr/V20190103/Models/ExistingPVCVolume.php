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
 * 已有PVC存储卷
 *
 * @method string getVolumeName() 获取<p>k8s存储名</p>
 * @method void setVolumeName(string $VolumeName) 设置<p>k8s存储名</p>
 * @method string getPVCName() 获取<p>pvc名</p>
 * @method void setPVCName(string $PVCName) 设置<p>pvc名</p>
 */
class ExistingPVCVolume extends AbstractModel
{
    /**
     * @var string <p>k8s存储名</p>
     */
    public $VolumeName;

    /**
     * @var string <p>pvc名</p>
     */
    public $PVCName;

    /**
     * @param string $VolumeName <p>k8s存储名</p>
     * @param string $PVCName <p>pvc名</p>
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
        if (array_key_exists("VolumeName",$param) and $param["VolumeName"] !== null) {
            $this->VolumeName = $param["VolumeName"];
        }

        if (array_key_exists("PVCName",$param) and $param["PVCName"] !== null) {
            $this->PVCName = $param["PVCName"];
        }
    }
}

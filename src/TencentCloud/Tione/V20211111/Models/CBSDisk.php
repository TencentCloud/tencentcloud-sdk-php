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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CBS 盘信息
 *
 * @method integer getVolumeSizeInGB() 获取<p>CBS 大小</p>
 * @method void setVolumeSizeInGB(integer $VolumeSizeInGB) 设置<p>CBS 大小</p>
 * @method string getDiskType() 获取<p>CBS 类型</p>
 * @method void setDiskType(string $DiskType) 设置<p>CBS 类型</p>
 */
class CBSDisk extends AbstractModel
{
    /**
     * @var integer <p>CBS 大小</p>
     */
    public $VolumeSizeInGB;

    /**
     * @var string <p>CBS 类型</p>
     */
    public $DiskType;

    /**
     * @param integer $VolumeSizeInGB <p>CBS 大小</p>
     * @param string $DiskType <p>CBS 类型</p>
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
        if (array_key_exists("VolumeSizeInGB",$param) and $param["VolumeSizeInGB"] !== null) {
            $this->VolumeSizeInGB = $param["VolumeSizeInGB"];
        }

        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }
    }
}

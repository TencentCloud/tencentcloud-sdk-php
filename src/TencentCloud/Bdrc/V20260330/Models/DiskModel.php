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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云盘信息
 *
 * @method string getDiskType() 获取<p>云盘类型</p>
 * @method void setDiskType(string $DiskType) 设置<p>云盘类型</p>
 * @method integer getDiskSize() 获取<p>云盘大小（单位GB，范围 (0, 32000]）</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>云盘大小（单位GB，范围 (0, 32000]）</p>
 * @method boolean getDeleteWithInstance() 获取<p>是否随实例删除（仅 DataDisks 元素能传）</p>
 * @method void setDeleteWithInstance(boolean $DeleteWithInstance) 设置<p>是否随实例删除（仅 DataDisks 元素能传）</p>
 */
class DiskModel extends AbstractModel
{
    /**
     * @var string <p>云盘类型</p>
     */
    public $DiskType;

    /**
     * @var integer <p>云盘大小（单位GB，范围 (0, 32000]）</p>
     */
    public $DiskSize;

    /**
     * @var boolean <p>是否随实例删除（仅 DataDisks 元素能传）</p>
     */
    public $DeleteWithInstance;

    /**
     * @param string $DiskType <p>云盘类型</p>
     * @param integer $DiskSize <p>云盘大小（单位GB，范围 (0, 32000]）</p>
     * @param boolean $DeleteWithInstance <p>是否随实例删除（仅 DataDisks 元素能传）</p>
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
        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DeleteWithInstance",$param) and $param["DeleteWithInstance"] !== null) {
            $this->DeleteWithInstance = $param["DeleteWithInstance"];
        }
    }
}

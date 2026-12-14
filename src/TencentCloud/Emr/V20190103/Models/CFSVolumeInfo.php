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
 * cfs简要信息
 *
 * @method string getType() 获取<p>cfs类型</p>
 * @method void setType(string $Type) 设置<p>cfs类型</p>
 * @method string getFileSystemId() 获取<p>cfs的id</p>
 * @method void setFileSystemId(string $FileSystemId) 设置<p>cfs的id</p>
 * @method string getSubPath() 获取<p>挂载的子目录</p>
 * @method void setSubPath(string $SubPath) 设置<p>挂载的子目录</p>
 * @method boolean getDisable() 获取<p>是否禁用cfs</p>
 * @method void setDisable(boolean $Disable) 设置<p>是否禁用cfs</p>
 */
class CFSVolumeInfo extends AbstractModel
{
    /**
     * @var string <p>cfs类型</p>
     */
    public $Type;

    /**
     * @var string <p>cfs的id</p>
     */
    public $FileSystemId;

    /**
     * @var string <p>挂载的子目录</p>
     */
    public $SubPath;

    /**
     * @var boolean <p>是否禁用cfs</p>
     */
    public $Disable;

    /**
     * @param string $Type <p>cfs类型</p>
     * @param string $FileSystemId <p>cfs的id</p>
     * @param string $SubPath <p>挂载的子目录</p>
     * @param boolean $Disable <p>是否禁用cfs</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("FileSystemId",$param) and $param["FileSystemId"] !== null) {
            $this->FileSystemId = $param["FileSystemId"];
        }

        if (array_key_exists("SubPath",$param) and $param["SubPath"] !== null) {
            $this->SubPath = $param["SubPath"];
        }

        if (array_key_exists("Disable",$param) and $param["Disable"] !== null) {
            $this->Disable = $param["Disable"];
        }
    }
}

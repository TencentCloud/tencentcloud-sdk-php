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
 * DeleteFileBackupSources请求参数结构体
 *
 * @method array getBackupSourceIds() 获取<p>备份源 ID 列表（bs-xxx/cfs-xxx/ins-xxx），单次最多 100 个</p>
 * @method void setBackupSourceIds(array $BackupSourceIds) 设置<p>备份源 ID 列表（bs-xxx/cfs-xxx/ins-xxx），单次最多 100 个</p>
 */
class DeleteFileBackupSourcesRequest extends AbstractModel
{
    /**
     * @var array <p>备份源 ID 列表（bs-xxx/cfs-xxx/ins-xxx），单次最多 100 个</p>
     */
    public $BackupSourceIds;

    /**
     * @param array $BackupSourceIds <p>备份源 ID 列表（bs-xxx/cfs-xxx/ins-xxx），单次最多 100 个</p>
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
        if (array_key_exists("BackupSourceIds",$param) and $param["BackupSourceIds"] !== null) {
            $this->BackupSourceIds = $param["BackupSourceIds"];
        }
    }
}
